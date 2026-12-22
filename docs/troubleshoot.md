# Troubleshooting

Each time we hit a problem (usually in setup), add an entry: the **symptom**, the **cause**, the **fix**.

- [Container doesn't pick up my Compose / Dockerfile change](#container-doesnt-pick-up-my-compose--dockerfile-change)
- [Dev container fails to start on Windows](#dev-container-fails-to-start-on-windows)
- [`git push` fails inside the container](#git-push-fails-inside-the-container)
- [My Go change isn't showing up](#my-go-change-isnt-showing-up)
- [`undefined: views.Something` when building the image](#undefined-viewssomething-when-building-the-image)
- [Test container waits forever for `web`](#test-container-waits-forever-for-web)
- [Browser goes to `https://web/` and fails](#browser-goes-to-httpsweb-and-fails)
- [Playwright: `ECONNREFUSED` or wrong host](#playwright-econnrefused-or-wrong-host)
- [Headed Chromium windows are blank](#headed-chromium-windows-are-blank)
- [Files in the repo owned by root or another user](#files-in-the-repo-owned-by-root-or-another-user)
- [gopls reports errors in files for another build tag](#gopls-reports-errors-in-files-for-another-build-tag)
- [`staging` disappears after merging into `main`](#staging-disappears-after-merging-into-main)

---

## Container doesn't pick up my Compose / Dockerfile change

**Symptom:** you changed `.docker/*.yaml`, `web/dockerfile` or `.docker/.env`, rebuilt, and nothing changed.

**Cause:** Dev Containers reuses the existing container when it can. A rebuilt image doesn't replace a container that's already running.

**Fix:** *Dev Containers: Rebuild Container*. If that still reuses it, remove the container first (from the host):

```sh
docker compose -f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env down
```

---

## Dev container fails to start on Windows

**Symptom:** *Reopen in Container* fails before the container starts, often with a Docker connection or mount error.

**Cause:** Docker Desktop isn't running, or the extension's Wayland socket mount fails on the host.

**Fix:** start Docker Desktop and wait for *Engine running*. If it still fails, add this to your **user** settings (not the workspace settings), then rebuild:

```json
"dev.containers.mountWaylandSocket": false
```

---

## `git push` fails inside the container

**Symptom:** `Permission denied (publickey)`.

**Cause:** the container sees only the files in your host's `~/.ssh` (mounted read-only). Keys held only by an agent, a password manager or a hardware token aren't there.

**Fix:** put a key file in `~/.ssh` (and add it to GitHub), or push from the host. Check with `ssh -T git@github.com` inside the container.

---

## My Go change isn't showing up

**Symptom:** you saved a `.go` or `.templ` file, but the page didn't change.

**Cause:** the build failed. Air prints the error and **keeps running the previous binary**.

**Fix:** read the `web` logs ([getting-started.md](getting-started.md#-watching-the-logs)) and fix the compile error. If air seems stuck, delete `web/dist/bin/server` and save a file to force a fresh build.

---

## `undefined: views.Something` when building the image

**Symptom:** `go build` in the Dockerfile fails on a templ component that exists.

**Cause:** `*_templ.go` files are gitignored and dockerignored, so they have to be generated inside the build.

**Fix:** the builder stage must run `go tool templ generate` before `go build`. It already does. If you get this locally, run `go tool templ generate` in `web/`.

---

## Test container waits forever for `web`

**Symptom:** the test container (or `docker compose run test`) hangs, and `docker ps` shows `web` as `(health: starting)` or `(unhealthy)`.

**Cause:** the test service waits for `web` to be healthy. In dev, the healthcheck runs `/app/web/dist/bin/server healthcheck`, which only exists after air's first successful build. A Go compile error leaves `web` unhealthy forever.

**Fix:** fix the build (see [above](#my-go-change-isnt-showing-up)). A container that's already unhealthy may need recreating.

---

## Browser goes to `https://web/` and fails

**Symptom:** Chromium (Playwright, codegen) turns `http://web/…` into `https://web/…`, and the trace shows a `307` with `Non-Authoritative-Reason: HSTS`.

**Cause:** `.web` is a real TLD on the HSTS preload list, so browsers force HTTPS for any `*.web` host.

**Fix:** use `http://web.test`, the network alias defined in Compose. `.test` is reserved and never preloaded. After adding or changing an alias, **recreate** the containers.

---

## Playwright: `ECONNREFUSED` or wrong host

**Symptom:** specs fail with `connect ECONNREFUSED` in CI but pass locally, or the other way round.

**Cause:** the spec hard-codes a host or port instead of using `BASE_URL`.

**Fix:** use relative paths (`page.goto('/demo')`) and let `baseURL` supply the host. `BASE_URL` must match the port `web` actually listens on.

---

## Headed Chromium windows are blank

**Symptom:** `bun run e2e:codegen` or a headed run opens windows with nothing in them.

**Cause:** Chromium picks X11 (`DISPLAY`) when it's set, and X11 forwarding from the container to a Wayland host renders nothing.

**Fix:** on a Wayland host, unset `DISPLAY` so Chromium uses Wayland. The `e2e:codegen` script does this, and the Playwright config passes `--ozone-platform=wayland` when `WAYLAND_DISPLAY` is set. For other headed commands, run `set -e DISPLAY` (fish) or `unset DISPLAY` (sh) first.

---

## Files in the repo owned by root or another user

**Symptom:** on the host you get *Permission denied* writing to `web/dist/`, test reports or `node_modules/`.

**Cause:** a container wrote those files as a UID that isn't yours: root (one-off `-u root` runs), or a test-container user whose UID differs from yours.

**Fix:** set `HOST_UID`/`HOST_GID` before opening the test container ([getting-started.md](getting-started.md#file-ownership-in-the-test-container)), then fix existing files once from the host:

```sh
sudo chown -R (id -u):(id -g) web/dist
```

(fish syntax. In bash, use `"$(id -u):$(id -g)"`.)

---

## gopls reports errors in files for another build tag

**Symptom:** red squiggles saying a function is undefined or redeclared, in a file guarded by `//go:build dev` or `!dev`.

**Cause:** gopls type-checks with one set of build tags at a time.

**Fix:** pick the tag set you're working on in VS Code settings: `"gopls": { "buildFlags": ["-tags=dev"] }`. CI vets both, so nothing slips through.

---

## `staging` disappears after merging into `main`

**Symptom:** after merging the `staging → main` PR, the `staging` branch is gone.

**Cause:** the repo setting *Automatically delete head branches* deletes the PR's source branch, and for a release PR that source branch is `staging`. CI can't do this: workflows run with `contents: read`.

**Fix:** turn on **Restrict deletions** in the `staging` ruleset, and keep the bypass list empty. To restore the branch, use *Restore branch* on the merged PR.
