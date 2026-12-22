# Testing

Four kinds of test, where each one lives, and how to run it.

---

## 🗺️ Overview

| Suite | Lives in | Runs in | Command | CI gate |
| --- | --- | --- | --- | --- |
| Unit | `*_test.go` next to the code | **web** container | `go test -race ./...` | PR → `staging` (`test`) |
| Integration | `*_test.go` with `//go:build integration` | **web** container | `go test -race -tags integration ./...` | PR → `staging` (`test`) |
| End-to-end | `web/test/e2e/**/*.spec.ts` | **test** container | `bun run e2e` | PR → `main` (`e2e`) |
| Load | `web/test/load/*.test.ts` | **test** container | `bun run load` | PR → `main` (`load`) |

`staging` proves the code is correct. `main` proves the **prod image** works: e2e and load run against the image built from `target: prod`, not the dev server.

---

## 🧪 Unit and integration (Go)

- Unit tests sit **next to the file they test** (`app.go` → `app_test.go`). There's no separate test tree.
- A test that opens real sockets, starts servers or needs a database or cache is an **integration** test. Put this as the file's first line:

  ```go
  //go:build integration
  ```

  Plain `go test ./...` skips it, and CI runs it in a second pass.
- Always run with `-race`. CI does.
- Run everything CI runs:

  ```sh
  sh /app/.github/scripts/test.sh
  ```

  It generates templ first, then tests `core` and `web`, each with and without `-tags integration`.

Run one package or test:

```sh
cd /app/web
go test -race ./app/ -run TestRunServer -v
```

---

## 🌐 End-to-end (Playwright)

Config: `web/playwright.config.ts`.

| Setting | Value |
| --- | --- |
| Browsers | chromium, firefox, webkit (every spec runs in all three) |
| Target | `BASE_URL` (required; the config throws if it's missing) |
| Parallel | fully parallel |
| Retries | 1 in CI, 0 locally |
| `test.only` | fails the run in CI |
| On failure | trace + screenshot kept |
| Results | `web/dist/e2e/results/` |
| HTML report | `web/dist/e2e/report/` |

From the **test** container, in `/app/web`:

```sh
bun run e2e                                  # all browsers
bunx playwright test --project=chromium      # one browser
bunx playwright test test/e2e/sys            # one folder
bunx playwright show-report dist/e2e/report  # open the last report
```

**Writing specs:**

- Group specs by area: `test/e2e/<area>/<thing>.spec.ts`.
- Use **relative URLs** (`page.goto('/demo')`, `request.get('/health')`). `baseURL` supplies the host, so the same spec works in dev, in CI and against any other target.
- Prefer role-based locators (`getByRole('button', { name: 'Save' })`) over CSS selectors.

**Recording a spec:** `bun run e2e:codegen http://web.test/demo` opens a browser and writes code as you click. It needs a display. On a Wayland host the script unsets `DISPLAY` so Chromium uses Wayland. See [troubleshoot.md](troubleshoot.md) if windows come up blank.

---

## 📈 Load (k6)

Script: `web/test/load/fire.test.ts`, written in TypeScript and run directly by k6.

| Setting | Value |
| --- | --- |
| Virtual users | 5 |
| Duration | 20 s |
| Pass if | p95 latency < 300 ms, failed requests < 1 %, checks > 99 % |
| Report | `web/dist/load/report/index.html` (k6 web dashboard export) |

```sh
bun run load
```

A breached threshold makes k6 exit non-zero, which fails the CI job. To add a scenario, add a new `*.test.ts` in `test/load/` and point a script in `package.json` at it.

---

## 🏃 Running the e2e and load suites without VS Code

From the host, in the repo root, with the dev `web` container already running (`--no-deps` doesn't start it). This runs the test image's default command, e2e and load together:

```sh
docker compose -f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env --profile test run --rm --no-deps test
```

To test the **prod image** the way CI does, copy `web/.env.ci` to `web/.env` and drop the dev file:

```sh
cp web/.env.ci web/.env
docker compose -p vwork-ci -f .docker/docker-compose.yaml --env-file .docker/.env --profile test run --build --rm test bun run e2e
docker compose -p vwork-ci -f .docker/docker-compose.yaml --env-file .docker/.env --profile test down --volumes
```

---

## 📂 Where output goes

Everything lands under `web/dist/` (gitignored):

```text
web/dist/
├── e2e/results/   traces, failure screenshots
├── e2e/report/    Playwright HTML report
└── load/report/   k6 dashboard
```

In CI these are uploaded as the `playwright-report` (on failure) and `k6-report` (always) artifacts.
