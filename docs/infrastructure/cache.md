# Cache

> **Status:** interface only. No implementation, no Compose service.

## Purpose

Valkey (Redis-compatible) holds short-lived data that's fine to lose:

- **session tokens**, which live only here. Refresh tokens live only in the [database](database.md).
- cached lookups that are expensive to recompute.

Nothing in the cache is the only copy of business data. Losing the cache means users log in again; nothing else breaks.

---

## 🔌 Interface

`core/infrastructure/cache/cache.go`:

```go
type Cache interface {
	Get(ctx context.Context, key string) (any, error)
	Set(ctx context.Context, key string, val any, ttl int) error
	Has(ctx context.Context, key string) (bool, error)
	Del(ctx context.Context, key string) error
	Clear(ctx context.Context) error
}
```

Write down here, once the implementation exists:

| Question | Answer |
| --- | --- |
| `ttl` unit (seconds?) and meaning of `0` | time-to-live in seconds, `0` means forever |
| what `Get` returns for a missing key (sentinel error vs `nil, nil`) | returns a `non-nill` error |
| how `val any` is encoded (JSON? string only?) | |
| what `Clear` clears: only vwork's key prefix, never `FLUSHALL` on a shared server | only `vwork` key prefix |

**Key naming:** `vwork:<area>:<id>`, e.g. `vwork:session:<token-hash>`. The prefix keeps keys apart if the Valkey instance is ever shared.

---

## 📁 Files in `core/infrastructure/cache/`

```text
core/infrastructure/cache/
├── cache.go       interface
├── valkey.go      implementation (planned)
└── valkey.conf    server config, if one is needed (planned)
```

---

## ⚙️ Configuration

`CACHE_HOST`, `CACHE_PORT`, `CACHE_PASSWORD` (supports `CACHE_PASSWORD_FILE`). See [configuration.md](../configuration.md#-variable-reference).

---

## 🔒 Security

- Valkey requires a password (`requirepass`) or an ACL user limited to the commands vwork uses.
- Reachable only on the Compose network. The port isn't published in the base file.
- **Deferred:** TLS between the app and Valkey, for the same reason as for the database.

---

## 🐳 Compose (to add)

Pin `VALKEY_IMAGE` in `.docker/.env`, add a `cache` service with a healthcheck (`valkey-cli ping`), and add it to `web.depends_on`.
