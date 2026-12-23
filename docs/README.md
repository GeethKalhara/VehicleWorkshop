# Documentation

Everything about vwork that doesn't fit in the [README](../README.md).

## How these docs are organised

- **Docs live here, in `docs/`.** Code folders don't get their own READMEs.
- **The tree mirrors the code.** `docs/infrastructure/database.md` describes `core/infrastructure/database/`; `docs/modules/<name>.md` describes `core/modules/<name>/`.
- **Setup files live next to the code they set up.** Migrations sit in `core/infrastructure/database/migrations/`, and any config a future component needs (a `valkey.conf`, say) sits in that component's folder. The matching doc explains them.
- **Markdown only.** GitHub renders it, it diffs in PRs, and diagrams can be written in [Mermaid](https://mermaid.js.org) right inside the file.
- **Progress goes in [PROGRESS.md](../PROGRESS.md)**, not in these docs.

## Index

### Working on vwork

| Doc | Covers |
| --- | --- |
| [getting-started.md](getting-started.md) | dev containers, first run |
| [development.md](development.md) | hot reload, adding routes, views, middleware, static assets, infrastructure |
| [configuration.md](configuration.md) | env files, secrets, variable reference |
| [testing.md](testing.md) | unit, integration, e2e, load |
| [troubleshoot.md](troubleshoot.md) | known problems and their fixes |
| [CONTRIBUTING.md](CONTRIBUTING.md) | branches, commits, pull requests |

### How it works

| Doc | Covers |
| --- | --- |
| [architecture.md](architecture.md) | layers, request flow, server lifecycle |
| [infrastructure/database.md](infrastructure/database.md) | PostgreSQL, roles, migrations |
| [infrastructure/cache.md](infrastructure/cache.md) | Valkey |
| [infrastructure/filestore.md](infrastructure/filestore.md) | file storage |
| [infrastructure/notifier.md](infrastructure/notifier.md) | email / SMS notifications |
| [modules/](modules/README.md) | business modules |

### Shipping it

| Doc | Covers |
| --- | --- |
| [ci-cd.md](ci-cd.md) | workflows, rulesets, releases, registries |
| [deployment.md](deployment.md) | running the prod image |

### Why it is the way it is

| Doc | Covers |
| --- | --- |
| [adr/](adr/README.md) | architecture decision records |
| [diagrams/](diagrams/README.md) | ER, use case, class, activity, state machine diagrams |
