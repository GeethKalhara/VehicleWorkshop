# Progress

What exists, what's in flight, what's next. Update this when something lands. The README never carries progress.

Last updated: 2026-12-22

## ✅ Done

- PHP → Go + templ migration started: the PHP code is preserved on the `archive/php` branch ([ADR 0001](docs/adr/0001-php-to-go-templ.md))
- HTTP server skeleton: `/health`, `/demo`, graceful shutdown, `server healthcheck` subcommand
- Plain HTTP only. TLS is terminated in front of the app ([ADR 0002](docs/adr/0002-tls-terminated-outside-app.md))
- Static asset pipeline (`web/build.config.ts`): hashed output plus manifest
- Dev containers: `web` (air + Bun watch) and `web-test` (Playwright + k6)
- Infrastructure interfaces in `core/infrastructure/`: `Database`, `Cache`, `Filestore`, `Notifier`
- CI/CD: verify → test → publish, images on GHCR and Docker Hub ([ci-cd.md](docs/ci-cd.md))

## 🚧 In progress

- Config loading (`config.Load()` with `NAME_FILE` secrets) — see [configuration.md](docs/configuration.md)

## 📋 Next

- Database implementation and the first migrations in `core/infrastructure/database/migrations/` (tool not chosen yet)
- Postgres and Valkey services in Compose
- Local-disk filestore implementation
- Serve built static assets from the Go server and ship them in the prod image
- First business modules in `core/modules/`
- `console/` app

## 🕓 Deferred

- Separate filestore service ([ADR 0003](docs/adr/0003-local-filestore-first.md))
- TLS between the app and Postgres/Valkey
- Deployment target ([deployment.md](docs/deployment.md))
