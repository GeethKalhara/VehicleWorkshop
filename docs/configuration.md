# Configuration

Where settings come from, where secrets go, and every variable the app reads.

---

## 🧭 Two kinds of `.env`

| File | Read by | Holds | Committed? |
| --- | --- | --- | --- |
| `.docker/.env` | `docker compose` (interpolation) and CI | image pins and tool versions | ✅ yes |
| `web/.env` | the **web** container at runtime (`env_file`) | the app's runtime config | ❌ never |

They are separate on purpose. `.docker/.env` is about **building**, and it's the same for everyone. `web/.env` is about **running**, and it differs per environment.

### Runtime env files: `<component>/.env`

Each runnable component reads `./<component>/.env`. Only `web` exists today. Templates sit next to it:

| File | Used in | Notes |
| --- | --- | --- |
| `web/.env.example` | dev | loaded by `docker-compose.dev.yaml` and by air; placeholder values, sets `APP_ENV=dev` |
| `web/.env.ci` | CI | copied to `web/.env` by `test.yml` before starting the prod image; throwaway values |
| `web/.env` | prod / local prod runs | created from `.env.example`; **gitignored** |

`.env` and `.env.*` are excluded from every image (`.dockerignore`), so config is never baked into an image. In production the image exists but the files don't: config comes from the platform (Compose `env_file`, `docker run --env-file`, or the host's secret store).

---

## 🔐 Secrets

> **Status:** planned. Today the app reads only `PORT`. The rest of this section describes the loader that's coming (`config.Load()`).

Every secret can be supplied in one of two ways, checked in this order:

1. `NAME_FILE=/path/to/file`: the value is the file's contents, with surrounding whitespace trimmed. This is how Docker/Compose secrets and most secret managers mount values.
2. `NAME=value`: a plain environment variable. Fine in dev, but avoid it in production, because env vars show up in `docker inspect` and in crash dumps.

The loader reads everything once at startup and reports **all** missing or invalid values together (`errors.Join`), then exits. A half-configured server never starts.

Rules:

- Real secrets are never committed. `.env.example` and `.env.ci` hold dummy values only, and say so.
- `*.pem`, `*.key` and `*.crt` are gitignored.
- CI credentials live in GitHub, not in the repo (see [ci-cd.md](ci-cd.md#-secrets-and-variables)).

---

## 📋 Variable reference

### web runtime (`web/.env`)

| Variable | Default | Required | Secret | Read by | Meaning |
| --- | --- | --- | --- | --- | --- |
| `PORT` | `80` | no | no | `main.go` | port the HTTP server listens on (all interfaces) |
| `APP_ENV` | unset | no | no | `build.config.ts` | `dev` = asset watcher, source maps, no minify. Presence matters, not the value: **don't set it in prod** |
| `DB_HOST` | — | planned | no | — | Postgres host (`db` in Compose) |
| `DB_PORT` | — | planned | no | — | Postgres port (`5432`) |
| `DB_NAME` | — | planned | no | — | database name |
| `DB_USER` | — | planned | no | — | app role (see [database.md](infrastructure/database.md#-roles)) |
| `DB_PASSWORD` | — | planned | **yes** | — | app role password; supports `_FILE` |
| `CACHE_HOST` | — | planned | no | — | Valkey host (`cache` in Compose) |
| `CACHE_PORT` | — | planned | no | — | Valkey port (`6379`) |
| `CACHE_PASSWORD` | — | planned | **yes** | — | Valkey password; supports `_FILE` |
| `FILE_STORE_PATH` | — | planned | no | — | root directory of the local filestore |
| `CSRF_KEY` | — | planned | **yes** | — | key for CSRF tokens; supports `_FILE` |

"Planned" means the variable is already in the env templates but no code reads it yet. When code starts reading one, change its row to name that code.

### Tests (set by Compose / CI)

| Variable | Where it's set | Meaning |
| --- | --- | --- |
| `BASE_URL` | `test` service (`http://web.test`) | target of Playwright and k6; both refuse to run without it |
| `CI` | `test.yml` (`-e CI=true`) | Playwright: forbids `test.only`, retries once |
| `K6_WEB_DASHBOARD` | `test` service | enables the k6 HTML dashboard |
| `K6_WEB_DASHBOARD_EXPORT` | `test` service | where the k6 report is written (`/app/web/dist/load/report/index.html`) |
| `HOST_UID`, `HOST_GID` | your host shell | UID/GID the dev test container runs as (default 1000) |

### Build pins (`.docker/.env`)

| Variable | Pins |
| --- | --- |
| `GO_VERSION`, `BUN_VERSION`, `PLAYWRIGHT_VERSION` | human-readable versions; must match the image tags below |
| `GOLANGCI_LINT_VERSION` | golangci-lint installed into the dev image |
| `GO_DEV_IMAGE` | dev container base (`mcr.microsoft.com/devcontainers/go`) |
| `GO_IMAGE` | builder stage for the prod binary |
| `RUNTIME_IMAGE` | prod base (`distroless/static-debian13:nonroot`) |
| `BUN_IMAGE` | Bun binary source and static-asset build stage |
| `PLAYWRIGHT_IMAGE` | test container base |
| `K6_IMAGE` | k6 binary source |
| `POSTGRES_IMAGE`, `VALKEY_IMAGE` | empty until those services are added |

Every image is pinned as `tag@sha256:<index digest>`. To bump one:

```sh
docker buildx imagetools inspect golang:1.27-trixie
```

Copy the top-level `Digest:` (the index digest, not a per-platform one), update the line and rebuild. Bump one image at a time and run CI before bumping the next. `@playwright/test` in `web/package.json` must stay equal to the Playwright image version.

Go tools (templ, air) are pinned in `web/go.mod` as `tool` dependencies, not here. JS dependencies are pinned in `web/bun.lock`.

---

## ➕ Adding a variable

1. Add it to `web/.env.example` (dev value) and `web/.env.ci` (CI value).
2. If it's a secret, read it through the `_FILE`-aware helper.
3. Add a row to the table above.
4. If production needs it, mention it in [deployment.md](deployment.md).
