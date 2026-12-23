# Architecture

How vwork is put together: the layers, how a request moves through them, and how the server starts and stops.

---

## 🧱 Layers

```mermaid
flowchart TD
   subgraph web ["web/ (module vwork/web)"]
      main[main.go] --> app[app/ composition root]
      app --> ctrl[app/controllers]
      app --> mw[app/middleware]
      ctrl --> views[views/ templ]
   end
   subgraph core ["core/ (module vwork/core)"]
      mods[modules/ facades] --> infra[infrastructure/]
   end
   console["console/ (planned)"] --> mods
   console --> infra
   app --> mods
   app --> infra
   infra --> pg[(PostgreSQL)]
   infra --> vk[(Valkey)]
   infra --> fs[(disk)]
   infra --> gt[(Gateways)]
```

| Layer | Folder | Knows about | Never imports |
| --- | --- | --- | --- |
| Infrastructure | `core/infrastructure/<name>/` | the outside world: Postgres, Valkey, disk, mail | modules, web |
| Modules | `core/modules/<name>/` | infrastructure **interfaces**, other modules' facades | web, concrete infrastructure |
| Web | `web/` | module facades, infrastructure interfaces | — |
| Console | `console/` | module facades, infrastructure | web |

Arrows only point down. Business rules live in modules. The web layer translates HTTP into facade calls and renders the results.

**Current state:** `core/infrastructure/` holds only the interfaces (`Database`, `Cache`, `Filestore`, `Notifier`). `core/modules/` and `console/` don't exist yet, and `web` doesn't import `core` yet. The two are separate Go modules. When `web` starts importing `core`, both builds (dev and the Dockerfile builder stage) need to see `core/`, through a `go.work` or a `replace` directive.

### Infrastructure folder convention

Each infrastructure component owns a folder, and **everything needed to set it up lives in that folder**:

```text
core/infrastructure/database/
├── database.go        interface
├── postgres.go        implementation (planned)
└── migrations/        schema files (planned), next to the code that uses them
```

Future components follow the same pattern: a Valkey config goes in `cache/`, filestore layout notes in `filestore/`, and so on. Each component has one doc in [infrastructure/](infrastructure/).

---

## 🔁 A request, end to end

```mermaid
sequenceDiagram
   participant B as Browser
   participant P as TLS proxy
   participant S as http.Server
   participant M as ServeMux
   participant W as Middleware chain
   participant C as Controller
   participant V as templ view
   B->>P: HTTPS
   P->>S: HTTP :80
   S->>M: route "GET /demo"
   M->>W: Logger(...)
   W->>C: handler
   C->>V: views.Demo(...)
   V-->>C: rendered into buffer
   C-->>B: 200 text/html
```

1. **TLS is not the app's job.** A reverse proxy or load balancer in front terminates HTTPS and forwards plain HTTP. The app serves HTTP/1.1 on `PORT` only ([ADR 0002](adr/0002-tls-terminated-outside-app.md)).
2. **Routing** uses the standard library `http.ServeMux` with method patterns (`"GET /health"`). There's no router library.
3. **Middleware** is `func(http.Handler) http.Handler`. `middleware.Chain(h, a, b)` makes `a` the outermost, so a request passes through `a`, then `b`, then `h`.
4. **Controllers** are grouped by area. Each file exposes `RegisterXController(mux, XDeps)` and takes its dependencies (middleware, facades) as a struct, so nothing is global.
5. **Views** are templ components. `views.Render` renders into a buffer first and only then writes. If rendering fails, the client gets a clean `500` instead of half a page with a `200`.

---

## ⏯️ Server lifecycle

`web/main.go` does three things:

```text
PORT (default 80)
 ├─ "server healthcheck"  → GET http://127.0.0.1:$PORT/health, exit 0 on 200, else 1
 └─ otherwise             → app.CreateServer(port) → app.RunServer(ctx, server)
```

**`CreateServer`** is the composition root. It wires, in order: infrastructure → module facades → middleware → controllers. Only middleware and controllers exist so far. It returns an `*http.Server` with:

| Setting | Value | Why |
| --- | --- | --- |
| `ReadHeaderTimeout` | 5 s | slowloris protection |
| `IdleTimeout` | 60 s | reclaim idle keep-alive connections |
| `MaxHeaderBytes` | 1 MiB | bound header memory |

**`RunServer`** runs `ListenAndServe` in a goroutine and blocks until one of:

- the listener fails, and the error is returned;
- `SIGINT`, `SIGTERM` or `SIGABRT` arrives;
- the passed context is cancelled.

It then calls `Shutdown` with a 10-second deadline, which stops accepting connections and lets in-flight requests finish. If that deadline passes, it force-closes with `Close`, and both errors are returned joined.

**Why a healthcheck subcommand:** the prod image is distroless, so there's no shell and no curl. The binary checks itself, and the Dockerfile's `HEALTHCHECK` runs `/usr/bin/server healthcheck`.

---

## 🎨 Static assets

`web/static/` is the source; `bun run build` turns it into `web/dist/static/` with content-hashed names plus a manifest at `web/dist/static/static.manifest.json`. Views will look up hashed names through the manifest. See [development.md](development.md#-static-assets).

**Current state:** the Go server doesn't serve `/static/` yet, and the prod image doesn't include the built static-assets.

---

## 📦 Images

One Dockerfile (`web/dockerfile`), several targets:

```mermaid
flowchart LR
   go[GO_IMAGE] --> builder["builder<br/>templ generate + go build"]
   builder --> prod["prod<br/>distroless, /usr/bin/server"]
   bun[BUN_IMAGE] --> static["static<br/>bun run build"]
   dev_base[GO_DEV_IMAGE] --> dev["dev<br/>air + bun watch"]
   bun --> dev
   pw[PLAYWRIGHT_IMAGE] --> test["test<br/>playwright + bun + k6"]
   bun --> test
   k6[K6_IMAGE] --> test
```

| Target | Used by | Contents |
| --- | --- | --- |
| `dev` | **web** dev container, CI `verify` | Go toolchain, golangci-lint, Bun, fish; repo bind-mounted |
| `test` | **test** dev container, CI `test` | Playwright browsers, Bun, k6, test files |
| `prod` | CI `test`, `publish`, deployment | one static binary, non-root, nothing else |

Every base image is pinned by digest in `.docker/.env`. The Dockerfile's `ARG`s default to `scratch`, so a missing pin fails loudly instead of pulling `latest`.

---

## 📚 Related

- [Decisions](adr/README.md): why each of these choices was made
- [Diagrams](diagrams/README.md): ER, use case, class, activity, state machine
