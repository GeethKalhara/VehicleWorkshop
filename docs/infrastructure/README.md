# Infrastructure

Each folder in `core/infrastructure/` is one external dependency behind a Go interface. Its setup files (migrations, config) live **in that folder**, and the doc for it lives here.

| Component | Code | Interface | Implementation | Backing service | Doc |
| --- | --- | --- | --- | --- | --- |
| Database | `core/infrastructure/database/` | `Database` | planned (Postgres) | PostgreSQL | [database.md](database.md) |
| Cache | `core/infrastructure/cache/` | `Cache` | planned (Valkey) | Valkey | [cache.md](cache.md) |
| Filestore | `core/infrastructure/filestore/` | `Filestore` | planned (local disk) | a mounted volume | [filestore.md](filestore.md) |
| Notifier | `core/infrastructure/notifier/` | `Notifier` | planned | email / SMS provider | [notifier.md](notifier.md) |

## Rules

- Modules depend on the **interface**, never on a concrete type. `CreateServer` (and `console`) choose the implementation.
- An interface describes what vwork needs, not everything the backing service can do.
- Errors are returned, never swallowed. When a backing service is down, the caller decides what happens.

## Template for a new component doc

```markdown
# <Component>

> **Status:** interface only | implemented | …

## Purpose
What vwork uses it for, in one paragraph.

## Interface
The Go interface, and what each method guarantees (errors, not-found behaviour, units).

## Files in core/infrastructure/<name>/
| File | What it is |

## Setup
Migrations, config files, Compose service, volumes.

## Configuration
| Variable | Meaning |  (also add these to configuration.md)

## Security
Auth, least privilege, network exposure.

## Deferred / open
What isn't done yet, and why.
```
