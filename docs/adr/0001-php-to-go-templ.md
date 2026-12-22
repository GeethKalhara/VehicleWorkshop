# 0001. Rewrite the server in Go with templ

- **Status:** Accepted
- **Date:** 2026-12-18

## Context

The first version was framework-free PHP on FrankenPHP. Writing the router, request pipeline and HTTP layer by hand worked, but most of the code we ended up maintaining wasn't business logic. It was there to work around PHP:

- **No real concurrency.** Slow work like notifications couldn't run in the background inside a request, so it needed a separate worker process and Valkey pub/sub to hand jobs to it. Server-sent events (SSE) depended on tuning FrankenPHP's worker pool.
- **A weak type system.** Keeping the layers apart took three extra tools (Deptrac, PHPat, PHPStan) and a growing set of architecture rules, because the language itself couldn't stop one layer from reaching into another.
- **Short-lived processes.** Services were rebuilt on every request, which led to a service registry and custom immutable collections to keep wiring and state predictable.
- **Untyped views.** Views were PHP files fed loosely typed variables from controllers. A renamed field broke at runtime, not at build time.
- **A heavy runtime.** The image needed the FrankenPHP runtime, extensions and Composer dependencies, plus a second process (the worker) to deploy and monitor.

## Decision

Rewrite the server in Go: the standard library `net/http` for HTTP, and [templ](https://templ.guide) for type-checked HTML views. The worker process and Valkey pub/sub are dropped. Valkey stays as the session-token cache. The PHP code is preserved on the `archive/php` branch.

## Consequences

- **Concurrency is built in.** Goroutines replace the worker process, and SSE connections are just long-running handlers.
- **The compiler enforces boundaries.** Static types, `go vet` and `internal/` packages replace most of the architecture-test tooling.
- **Views are checked at build time.** templ components are Go functions, so a wrong field or a missing argument fails the build.
- **Deployment is one static binary** in a distroless image a few MB in size, and there's no second process to run.
- **The design work carries over unchanged:** the schema and the ER, use case and state machine diagrams.
- **The cost:** the PHP code is rewritten rather than reused, and the frontend side has to learn templ syntax. templ is close to plain HTML, which keeps that cost small.

## Alternatives considered

- **Stay on PHP and trim the tooling.** The workarounds exist because of what PHP lacks. Removing them brings back the problems they solve.
