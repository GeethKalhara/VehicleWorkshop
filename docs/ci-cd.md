# CI/CD

What runs when, what blocks a merge, and how an image gets to the registries.

---

## 🌊 The flow

```mermaid
flowchart LR
   PR1["PR → staging"] --> V["verify.yml<br/>check · test"]
   V -->|merge| S[staging]
   S --> PR2["PR staging → main"]
   PR2 --> G["main-guard.yml<br/>source"]
   PR2 --> T["test.yml<br/>e2e → load"]
   G & T -->|merge| M[main]
   M --> P1["publish.yml<br/>:latest"]
   M -->|git tag vX.Y.Z| P2["publish.yml<br/>:X.Y.Z"]
```

---

## ⚙️ Workflows

| Workflow | Trigger | Jobs | What it proves |
| --- | --- | --- | --- |
| `verify.yml` | PR into `staging`, push to `staging` | `check`, `test` | the code is formatted, lint-clean, type-checks, and unit + integration tests pass |
| `main-guard.yml` | PR into `main` | `source` | the PR comes from **this repo's** `staging` branch |
| `test.yml` | PR into `main` | `e2e`, then `load` | the **prod image** serves pages in three browsers and meets the load thresholds |
| `publish.yml` | push to `main`, push of a `v*` tag | `image`, then `dockerhub` | builds the prod image once and puts it in both registries |

### `verify.yml`

Both jobs build the **dev** image and run a script inside a one-off container:

```text
docker compose … run --rm --no-deps -u root -e GOFLAGS=-buildvcs=false web sh /app/.github/scripts/<script>.sh
```

- `--no-deps`: no database, no test container.
- `-u root`: the runner's checkout is owned by a different UID than the image's `vscode` user.
- `-buildvcs=false`: stops Go from reading git metadata in a repo owned by another user.

| Job | Script | Runs |
| --- | --- | --- |
| `check` | `.github/scripts/check.sh` | `go vet` + `golangci-lint` (core, web; web also with `-tags dev`), `gofmt -l`, `bun run typecheck` |
| `test` | `.github/scripts/test.sh` | `go test -race`, with and without `-tags integration`, for core and web |

The scripts are plain `sh`, so you can run them unchanged inside the **web** dev container.

### `test.yml`

Uses **only** the base Compose file, so it tests the prod image with its real `HEALTHCHECK`:

1. `cp web/.env.ci web/.env`
2. `docker compose … --profile test run --build --rm -e CI=true test bun run e2e`, which builds `prod` and `test`, then waits for `web` to be healthy.
3. On failure: dump `web` logs and upload `playwright-report`.
4. `load` repeats this with `bun run load` and always uploads `k6-report`.
5. `down --volumes`.

### `publish.yml`

1. **`image`**: for a tag, check that it points at a commit on `main` (`git merge-base --is-ancestor`), and fail if it doesn't. Then load the pins from `.docker/.env` into step outputs, build `target: prod` and push to GHCR. Outputs the image **digest**.
2. **`dockerhub`**: copy that exact digest from GHCR to Docker Hub with `docker buildx imagetools create`. Nothing is rebuilt, so both registries hold byte-identical images.

Concurrency is per ref with `cancel-in-progress: false`: a publish is never aborted halfway.

---

## 🛡️ Rulesets (GitHub → Settings → Rules)

| Target | Rules |
| --- | --- |
| `staging` | PR required · required checks `check`, `test` · no force-push · **restrict deletions** |
| `main` | PR required · required checks `source`, `e2e`, `load` · branch must be up to date · no force-push · restrict deletions |
| tags `v*` | restrict creation, update and deletion · bypass: **Repository admin** |

"Restrict deletions" on `staging` matters because the repo setting *Automatically delete head branches* would otherwise delete `staging` after every `staging → main` merge.

---

## 🏷️ Images and tags

| Registry | Image |
| --- | --- |
| GHCR | `ghcr.io/sneera-p/vwork-web` |
| Docker Hub | `docker.io/5n33ra/vwork-web` |

Tags come from one shared rule set (`env.IMAGE_TAGS` in `publish.yml`), so both registries always get the same ones:

| Event | Tags pushed |
| --- | --- |
| merge to `main` | `latest` |
| tag `v1.4.2` | `1.4.2` |

Tags are movable labels and digests are immutable. Deploy by tag for convenience, or by `@sha256:…` digest when you need to know exactly what's running.

Docker Hub exists alongside GHCR because Google Cloud can't pull from GHCR.

---

## 🚀 Cutting a release

Only repository admins can create `v*` tags.

1. Make sure `main` is green and has the commit you want.
2. Tag it with a semver version and push the tag:

   ```sh
   git fetch origin
   git tag -a v0.2.0 origin/main -m "v0.2.0"
   git push origin v0.2.0
   ```

3. `publish.yml` pushes `:0.2.0` to both registries. A tag on a commit that isn't on `main` fails the publish.

Use `vMAJOR.MINOR.PATCH`. The `v` is stripped from the image tag.

---

## 🔑 Secrets and variables

Set in GitHub → Settings → Secrets and variables → Actions:

| Name | Kind | Value |
| --- | --- | --- |
| `DOCKERHUB_USERNAME` | **variable** | `5n33ra` |
| `DOCKERHUB_TOKEN` | **secret** | a Docker Hub **access token** with Read & Write (Docker Hub → Account settings → Personal access tokens). Never the account password. |

GHCR needs nothing: `GITHUB_TOKEN` with `packages: write` is enough. Every workflow defaults to `contents: read`.

Other settings:

- Actions → General → *Fork pull request workflows*: require approval for outside contributors.
- General → *Automatically delete head branches*: can stay on, because the `staging` ruleset protects `staging`.

---

## 🛠️ Changing CI

- Logic belongs in `.github/scripts/*.sh`, not inline YAML. Scripts run identically in the dev container.
- Image versions come from `.docker/.env` only. Never hard-code a version in a workflow.
- A new required check must be added to the ruleset, or it won't block merges.
