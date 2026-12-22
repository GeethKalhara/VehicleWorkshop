# 0004. Run checks in CI, not git hooks

- **Status:** Accepted
- **Date:** 2026-12-20

## Context

The PHP version ran style and static-analysis checks in `pre-commit` and `pre-push` hooks. Hooks are per-clone. They have to be installed, can be skipped with `--no-verify`, and behave differently depending on each machine's tools.

## Decision

All checks (gofmt, go vet, golangci-lint, tsc, tests) run in GitHub Actions, inside the same dev image everyone develops in. The logic lives in `.github/scripts/*.sh`, so anyone can run exactly the same thing locally. There are no git hooks.

## Consequences

- One source of truth, and nothing to install.
- Mistakes are caught at PR time instead of commit time. A failing PR costs a push and a fix commit.
- CI must stay fast, or people stop waiting for it.
