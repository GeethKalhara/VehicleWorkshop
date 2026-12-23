# Getting started

From a fresh clone to a running server, plus the test container.

---

## 🧰 Prerequisites

| Tool | Why |
| --- | --- |
| Docker (Desktop on Windows/macOS) | everything runs in containers |
| VS Code + **Dev Containers** extension | opens the repo inside the dev containers |
| `~/.gitconfig` on the host | mounted read-only so commits carry your identity |
| `~/.ssh` on the host | mounted read-only so `git push` over SSH works |

Both mounts are required: if either path is missing, the container fails to start.

You don't need Go, Bun or Node on your machine. They're inside the images.

---

## 🐳 The two dev containers

There are two dev container definitions, both built from `.docker/docker-compose.yaml` + `.docker/docker-compose.dev.yaml`:

| Container | Folder | Runs | Use it for |
| --- | --- | --- | --- |
| **web** | `.devcontainer/web/` | air (Go hot reload) + Bun static asset watcher | writing Go, templ, TS and CSS |
| **test** | `.devcontainer/web-test/` | an idle shell in the Playwright image, plus `web` beside it | e2e, load tests, Playwright codegen |

Your project folder is mounted at `/app` in both, so edits apply without a rebuild. Rebuild only after changing a Dockerfile, a Compose file or `.docker/.env`.

### Open **web**

1. *Dev Containers: Reopen in Container* → **web**.
2. On first create, `postcreate.fish` sets up the fish prompt. On every start, `poststart.fish` runs `git pull`, `go mod download`, `go install tool` and `bun install`.
3. The container's command runs `bun run watch` and `go tool air` together. Their logs appear in the container log (see [Watching the logs](#-watching-the-logs)).
4. Open <http://localhost/health> (→ `ok`) and <http://localhost/demo>.

Closing VS Code stops the Compose project (`shutdownAction: stopCompose`).

### Open **test**

1. *Dev Containers: Reopen in Container* → **test**. This starts `web` too, and the test container waits until `web` is healthy.
2. You're now `pwuser` in the Playwright image, with `bun` and `k6` installed.
3. Run `bun run e2e` or `bun run load` from `/app/web`. See [testing.md](testing.md).

The test container leaves the stack running when you close it (`shutdownAction: none`), so it doesn't take down a **web** window you have open.

### File ownership in the test container

The test service runs as `${HOST_UID:-1000}:${HOST_GID:-1000}` so files it writes into the repo (reports, snapshots) belong to you on the host. If your host UID isn't 1000, export these before opening the container. In fish:

```fish
set -Ux HOST_UID (id -u)
set -Ux HOST_GID (id -g)
```

Run `id -u` to check. On Docker Desktop (Windows/macOS) this doesn't matter.

---

## 🌐 Hostnames

Inside the Compose network, the web server is reachable as `web.test`, not `web`. `.web` is an HSTS-preloaded TLD, so browsers silently upgrade `http://web/` to HTTPS and fail. The `.test` TLD is reserved and never preloaded. Tests use `BASE_URL=http://web.test`.

---

## 📜 Watching the logs

From a terminal on the host, in the repo root:

```sh
docker compose -f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env logs -f web
```

Air prints Go build errors. Lines prefixed `static:` come from the static asset watcher.

---

## 🔑 Git inside the container

`~/.gitconfig` and `~/.ssh` are mounted read-only, so `git commit` and `git push` over SSH work as they do on the host. If pushing fails, check that the key is in `~/.ssh` itself. An agent-only key (1Password, KeePassXC, a hardware key) isn't visible to the container.

---

## Next

- [development.md](development.md): the edit-reload loop and how to add things
- [configuration.md](configuration.md): what goes in `web/.env`
- [troubleshoot.md](troubleshoot.md): if something above didn't work
