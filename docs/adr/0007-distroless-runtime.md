# 0007. Distroless runtime with a self-healthcheck

- **Status:** Accepted
- **Date:** 2026-12-21

## Context

The Go server compiles to one static binary (`CGO_ENABLED=0`). It needs no libc, no shell and no package manager at runtime. Container healthchecks usually call `curl` or `wget`, and neither exists in a minimal image.

## Decision

The prod image is `gcr.io/distroless/static-debian13:nonroot` with `/usr/bin/server` as the only added file. The binary checks its own health: `server healthcheck` requests `http://127.0.0.1:$PORT/health` and exits 0 or 1. The Dockerfile's `HEALTHCHECK` calls that.

## Consequences

- A tiny image with very little attack surface. It runs as a non-root user (UID 65532).
- No shell to `exec` into. Debugging happens from outside: logs, the health endpoint, a debug sidecar.
- Volumes must be writable by UID 65532.
- `/health` must stay cheap and must not need a database to answer `200`. A liveness check that fails whenever a dependency blips makes the platform restart a healthy server.

## Alternatives considered

- **`scratch`.** It has no CA certificates, no `/etc/passwd` and no non-root user. distroless/static provides those.
- **Alpine + curl.** That ships a shell and a package manager for the sake of one HTTP request.
