#!/bin/sh
# Formatting, vet, lint and typecheck. Runs inside the dev image.
set -eu


# Core
cd /app/core
go vet ./...
golangci-lint run ./...


# Web
cd /app/web
bun run build
go tool templ generate

unformatted="$(gofmt -l /app/web /app/core)"
if [ -n "$unformatted" ]; then
   echo "Not gofmt-formatted:"
   echo "$unformatted"
   exit 1
fi

go vet ./...
go vet -tags dev ./...
golangci-lint run ./...

bun install --frozen-lockfile
bun run typecheck
