# Development guide

The day-to-day loop, and recipes for the things you'll add most often.

---

## 🔥 The hot-reload loop

The **web** container runs two watchers side by side (`CMD` in the `dev` stage):

| Watcher | Watches | Does | Output |
| --- | --- | --- | --- |
| **air** (`web/.air.toml`) | `*.go`, `*.templ` | `go tool templ generate && go build -tags dev`, then restarts the server | `web/dist/bin/server` |
| **Bun** (`bun run watch`) | `web/static/**` | rebuilds TS/CSS, copies other files, rewrites the manifest | `web/dist/static/`, `web/dist/bin/asset.manifest.json` |

Notes:

- Air loads `web/.env.example` itself (`env_files`), so the dev server always has its placeholder config.
- Air ignores `dist/`, `node_modules/`, `test/`, `static/`, `*_test.go` and `*_templ.go`. Generated templ files don't trigger a second rebuild.
- When a build fails, air prints the error and **keeps running the last binary**. If the page didn't change, read the log before assuming your change was wrong.
- The Bun watcher debounces events by 50 ms and never runs two builds at once: changes made during a build trigger exactly one more build afterwards. A failed build keeps the previous output, and a successful one deletes files that are no longer produced.

Generated files (`*_templ.go`, `dist/`) are gitignored. Never commit them.

---

## 🏷️ Build tags

| Tag | Meaning | Built by |
| --- | --- | --- |
| `dev` | dev-only code paths (`//go:build dev` vs `//go:build !dev`) | air, `go vet -tags dev` in CI |
| `integration` | tests that need real network/services | `go test -tags integration` |

Prod builds use no tags. CI vets both the tagged and untagged builds, so code behind either side of `dev` can't rot. If gopls flags errors in a file excluded by the current tags, set `"gopls": {"buildFlags": ["-tags=dev"]}` in your VS Code settings.

---

## ➕ Add an endpoint

1. **Pick the controller file** in `web/app/controllers/` for the area (e.g. `customer.go`), or create one.
2. **Declare its dependencies** as a struct and a register function:

   ```go
   type CustomerDeps struct {
   	Logger middleware.Middleware
   	// Customers customers.Facade   (once modules exist)
   }

   func RegisterCustomerController(mux *http.ServeMux, deps CustomerDeps) {
   	mux.Handle("GET /customer/login", middleware.Chain(
   		http.HandlerFunc(loginPage),
   		deps.Logger,
   	))
   }
   ```

3. **Wire it** in `web/app/app.go` → `CreateServer`, under `// register controllers`.
4. **Write the handler.** Parse input, call a facade, render a view or write a response. Business rules don't belong here.
5. **Test it:** a unit test next to the controller, plus a Playwright spec under `web/test/e2e/<area>/` if it's a page.

Rules:

- Use method-qualified patterns (`"POST /customer/login"`), so the mux returns `405` for wrong methods on its own.
- A route returns either a full page or a fragment, never both. Fragments get their own routes.

## ➕ Add middleware

1. Add a constructor to `web/app/middleware/` that returns `middleware.Middleware`:

   ```go
   func RequireAuth(sessions cache.Cache) Middleware {
   	return func(next http.Handler) http.Handler {
   		return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
   			// check, then next.ServeHTTP(w, r) or write an error and return
   		})
   	}
   }
   ```

2. Build it once in `CreateServer`, under `// register middleware`, and pass it to controllers through their `Deps` struct.
3. Order matters: `Chain(h, a, b)` runs `a` first.

## ➕ Add a view

1. Create `web/views/<area>/<name>.templ` (or `web/views/<name>.templ` for shared pieces).
2. Render it from a handler with `views.Render(w, r, views.Name(args...))`.
3. Air regenerates `*_templ.go` on save. If you edit outside the container, run `go tool templ generate` from `web/`.

Each view comes in up to three parts: the `.templ` markup, a CSS entrypoint and a TS entrypoint under `web/static/`. No inline `<style>` or `<script>`.

## 🎨 Static assets

Everything under `web/static/` is picked up automatically:

| File | Treated as | Example |
| --- | --- | --- |
| `*.ts`, `*.css` outside `components/` | an **entrypoint**, bundled | `css/customer.css` → `css/customer-x4j2av4s.css` |
| `*.ts`, `*.css` inside any `components/` | imported only, never its own bundle | `ts/components/button.ts` |
| anything else (images, fonts…) | copied with a content hash | `img/logo.png` → `img/logo-k3j9x2a1.png` |
| `tsconfig*.json`, `*.d.ts`, `*.test.ts`, `*.spec.ts`, `*.md`, dotfiles, editor temp files | ignored | |

Images and fonts imported from CSS or TS land in `media/`, and chunks shared between entrypoints land in `chunks/`. URLs are served from `/static/`.

Prod builds (`bun run build`) minify and strip `console`/`debugger`. Dev builds (`bun run watch`, or with `APP_ENV=dev` set) keep readable output and external source maps.

`bun run typecheck` type-checks `static/`, `test/e2e/` and `test/load/`. CI runs it.

## ➕ Add an infrastructure component

1. Create `core/infrastructure/<name>/` with the interface in `<name>.go`.
2. Put the implementation(s) next to it (`postgres.go`, `local.go`, …).
3. **Put its setup files in the same folder**: migrations, config files, seed data. Not in a top-level `sql/` or `config/`.
4. Add its config variables to the env templates and [configuration.md](configuration.md).
5. If it's a service, add it to `.docker/docker-compose.yaml` and pin its image in `.docker/.env`.
6. Write `docs/infrastructure/<name>.md` from the template in [infrastructure/](infrastructure/README.md).

## ➕ Add a module

1. Create `core/modules/<name>/` exposing one facade type, the only thing other packages may use.
2. Keep internal types in an `internal/` subpackage. Go enforces that nobody else can import it.
3. Depend on infrastructure **interfaces**, received through the constructor.
4. Write `docs/modules/<name>.md`.

---

## 🧹 Formatting and linting

| Tool | Scope | Enforced by |
| --- | --- | --- |
| `gofmt` | all Go | CI (`check.sh` fails on any unformatted file) |
| `go vet` | `core`, `web` (with and without `-tags dev`) | CI |
| `golangci-lint` (pinned in `.docker/.env`) | `core`, `web` | CI |
| `tsc` | static, e2e, load | CI (`bun run typecheck`) |
| EditorConfig | everything | your editor: 3-space indent, LF, final newline; Go uses tabs |

VS Code formats on save. Run `sh /app/.github/scripts/check.sh` in the **web** container to see exactly what CI will see.

---

## 🧮 Handy commands

```sh
# lines of code, excluding generated output
cloc . --exclude-dir=.git,node_modules --fullpath --not-match-d='(^|/)(dist|_templ.go)(/|$)'

# rebuild just the dev image (host terminal, repo root)
docker compose -f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env build web

# build and run the prod image locally (needs web/.env)
docker compose -f .docker/docker-compose.yaml --env-file .docker/.env up --build web
```
