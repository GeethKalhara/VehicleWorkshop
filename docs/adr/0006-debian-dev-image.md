# 0006. Debian-based dev container, not Alpine

- **Status:** Accepted
- **Date:** 2026-12-21

## Context

We tried an Alpine-based dev image to keep it small. VS Code's Dev Containers integration failed on it: its server's requirement checks failed, dev container features assume bash, and named build contexts in the Dockerfile didn't resolve.

## Decision

The dev image is based on `mcr.microsoft.com/devcontainers/go` (Debian trixie), pinned by digest. The prod image stays minimal (distroless, [0007](0007-distroless-runtime.md)), so the dev image's size never reaches production.

## Consequences

- VS Code attaches reliably, and the usual tooling (bash, apt) is there.
- A larger dev image. It's built once per machine and cached.
- Tools are installed in the Dockerfile rather than through dev container features, so versions stay pinned in `.docker/.env`.
