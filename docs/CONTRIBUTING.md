# Contributing

How changes get from your branch into a release.

---

## 🌿 Branches

```mermaid
flowchart LR
   F["your branch<br/>(dev/*, ci/*, fix/*, …)"] -->|PR| S[staging]
   S -->|PR, only staging| M[main]
   M -->|tag vX.Y.Z| R[release image]
```

| Branch | Purpose | Who merges into it |
| --- | --- | --- |
| feature branches | your work | you |
| `staging` | integration; must pass `check` + `test` | PRs from any branch or fork |
| `main` | release line; must pass `source` + `e2e` + `load` | PRs **from `staging` only** |

- **Always open your PR against `staging`.** A PR into `main` from anything else fails the `source` check.
- Name branches by area: `dev/<thing>`, `fix/<thing>`, `ci/<thing>`, `docs/<thing>`.
- Don't push directly to `staging` or `main`. Rulesets block it.

---

## ✍️ Commits

The style used in history is `type(scope): summary`:

```text
fix(http): remove extra https, http/3 servers from Go executable
config(docker): rename container images with vwork- prefix
docs(readme): add quick start
```

Common types are `feat`, `fix`, `config`, `docs`, `test` and `refactor`. The scope is the area you touched. If a commit needs explaining, put the explanation in the body, not in a longer summary line.

---

## ✅ Before opening a PR

There are no git hooks. CI runs the checks, so nobody's local setup can disagree with it. You can run the same scripts yourself inside the **web** container:

```sh
sh /app/.github/scripts/check.sh   # gofmt, go vet, golangci-lint, tsc
sh /app/.github/scripts/test.sh    # unit + integration tests, with -race
```

The e2e and load suites run only on PRs into `main`. Run them from the **test** container if your change touches pages or routes. See [testing.md](testing.md).

---

## 🔍 Pull requests

- Keep each PR to one change. Unrelated fixes go in their own PR.
- Say what changed and why. Link the issue if there is one.
- If the PR changes a decision, add an [ADR](adr/README.md). If it changes how something is set up or run, update the matching doc in `docs/`.
- If it adds an environment variable, add it to `web/.env.example`, `web/.env.ci` and [configuration.md](configuration.md).
- Merges into `main` are releases-in-waiting. Tagging is covered in [ci-cd.md](ci-cd.md#-cutting-a-release).
