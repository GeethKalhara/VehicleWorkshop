# 0003. Local-disk filestore first; separate service later

- **Status:** Accepted
- **Date:** 2026-12-19

## Context

vwork stores uploads (vehicle photos, damage records) and generated files (invoices). The options were a volume on local disk, a separate filestore container, or cloud object storage. The deployment target isn't chosen yet.

## Decision

Implement the `Filestore` interface over local disk first (`FILE_STORE_PATH`, a mounted volume). A separate filestore service stays a deferred option behind the same interface.

## Consequences

- No extra service to run or secure now.
- The app needs a writable volume. That rules out multiple replicas sharing files, unless the volume itself is shared.
- Switching later touches `CreateServer` only, because modules see the interface and nothing else.

## Alternatives considered

- **A separate filestore container now.** It's more to build, secure and deploy before anything needs it.
- **Cloud object storage.** It depends on a deployment target that isn't chosen yet.
