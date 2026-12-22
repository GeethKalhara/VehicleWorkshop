# Architecture decision records

One file per decision: what we chose, why, and what it costs us.

| # | Decision | Status |
| --- | --- | --- |
| [0001](0001-php-to-go-templ.md) | Rewrite the server in Go with templ | Accepted |
| [0002](0002-tls-terminated-outside-app.md) | Terminate TLS outside the app; serve plain HTTP | Accepted |
| [0003](0003-local-filestore-first.md) | Local-disk filestore first; separate service later | Accepted |
| [0004](0004-checks-in-ci-not-hooks.md) | Run checks in CI, not git hooks | Accepted |
| [0005](0005-publish-to-ghcr-and-docker-hub.md) | Publish to GHCR and Docker Hub, same digest | Accepted |
| [0006](0006-debian-dev-image.md) | Debian-based dev container, not Alpine | Accepted |
| [0007](0007-distroless-runtime.md) | Distroless runtime with a self-healthcheck | Accepted |

## Rules

- **Never rewrite an accepted ADR.** If a decision changes, write a new ADR that says `Supersedes 000N`, and change the old one's status to `Superseded by 000M`. Changing nothing but the status line is the one allowed edit.
- Number sequentially, `NNNN-kebab-title.md`. Copy [0000-template.md](0000-template.md).
- Keep each one short enough to read in two minutes.
- Add a row to the table above in the same PR.

PHP-era decisions are kept in `docs/decisions.md` on the `archive/php` branch.
