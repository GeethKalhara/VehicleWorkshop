#!/bin/sh
# Unit + integration tests for all Go modules. Runs inside the dev image.
set -eu


# Core
cd /app/core
go test -race ./...
go test -race -tags integration ./...


# Web
cd /app/web
go tool templ generate
go test -race ./...
go test -race -tags integration ./...
