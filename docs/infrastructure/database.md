# Database

> **Status:** interface only. No implementation, no Compose service and no migrations yet. The migration tool isn't chosen yet.

## Purpose

PostgreSQL holds all durable business data: identities, customers, vehicles, appointments, jobs, quotations, invoices, inventory. Refresh tokens live here too, and only here. Session tokens live in the [cache](cache.md).

Data model: [ER diagram](../diagrams/README.md).

---

## 🔌 Interface

`core/infrastructure/database/database.go`:

```go
type QueryFunc func(query string, params map[string]any) ([]map[string]any, error)

type Database interface {
	Execute(ctx context.Context, query func(query QueryFunc) error) error
	Query(ctx context.Context, sql string, params map[string]any) ([]map[string]any, error)
}
```

| Method | Intended meaning |
| --- | --- |
| `Query` | one statement, its own implicit transaction; returns rows as column → value maps |
| `Execute` | a unit of work: every `QueryFunc` call inside the callback runs in **one transaction**. Returning an error from the callback rolls back; returning `nil` commits. |

Parameters are **named** (`params map[string]any`). Values are always bound, never interpolated into SQL.

Write down here, once decided: the named-parameter syntax (`:name` / `@name`), how `NULL` and timestamps map to Go values, and the error returned for "no rows".

---

## 📁 Files in `core/infrastructure/database/`

```text
core/infrastructure/database/
├── database.go       interface
├── postgres.go       implementation (planned)
└── migrations/       schema changes (planned)
```

Migrations sit **next to the code that depends on them**. There's no top-level `migrations/` or `sql/`.

---

## 🧬 Migrations

> **Tool: TBD.** The rules below hold whichever tool is chosen. Fill in the 🔧 parts once it is.

**Rules** (proposed: confirm them, or strike them, when the tool is chosen):

1. **One file (or up/down pair) per change**, ordered by a numeric prefix: `0001_identity.sql`, `0002_system_config.sql`, …
2. **An applied migration is never edited.** To fix a mistake, write a new migration that corrects it. CI or the runner should fail if an applied file's contents change.
3. Each migration is applied **in a transaction**, and recorded in a tracking table (`schema_migrations`: version, applied_at) in that same transaction.
4. Migrations run as the **migration role**, never the app role. See [Roles](#-roles).
5. Migrations are **not** run automatically when the web server starts. Running them is an explicit step, so two replicas can't race each other and a bad migration can't crash-loop the app.
6. Schema, constraints, indexes and seed data that the app needs to work (roles, permissions, settings) go in migrations. Dev-only sample data doesn't.

🔧 **To fill in once the tool is chosen:**

| Question | Answer |
| --- | --- |
| Tool | goose / golang-migrate / own runner |
| File naming | `NNNN_name.sql` or `NNNN_name.up.sql` + `.down.sql` |
| Down migrations | supported? required? |
| How it's run in dev | e.g. `go run ./console migrate up` in the **web** container |
| How it's run in CI | before `e2e`, against the CI database |
| How it's run in prod | e.g. a one-off container from the same image, before rollout |
| Embedded in the binary? | `//go:embed migrations/*.sql` makes the image self-contained |

**Prior art:** the PHP version's schema is on the `archive/php` branch in `migrations/0000…0006_*.sql`, with its runner `migrate.sh`. It's the starting point for porting the schema.

---

## 👤 Roles

| Role | Used by | Can |
| --- | --- | --- |
| **migration role** (owner) | the migration step | `CREATE`/`ALTER`/`DROP`; owns every table |
| **app role** (`DB_USER`) | web, console at runtime | `SELECT`/`INSERT`/`UPDATE`/`DELETE` on app tables, `USAGE` on sequences. No DDL, doesn't own anything. |

The app role gets its grants from a migration. A SQL injection through the app can't drop tables or change the schema.

---

## ⚙️ Configuration

`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (supports `DB_PASSWORD_FILE`). See [configuration.md](../configuration.md#-variable-reference). The migration role's credentials are separate, and only the migration step receives them.

---

## 🐳 Compose

A commented-out `db` service is waiting in `.docker/docker-compose.yaml`. To enable it:

1. Pin `POSTGRES_IMAGE` in `.docker/.env` (tag + index digest) and use it in place of `postgres:18`.
2. Uncomment the service, the `postgres_data` volume and `web.depends_on.db` (`condition: service_healthy`).
3. Don't publish its port to the host in the base file. If you need to reach it from the host in dev, publish the port in the dev override only.

---

## 🔒 Security

- Postgres is reachable only on the Compose network.
- The app connects as the least-privilege app role.
- Passwords come from `*_FILE` in production.
- **Deferred:** TLS with certificate verification between the app and Postgres. Inside a single Compose network, traffic doesn't leave the host. It becomes required once the database runs on a different machine or a managed service.
