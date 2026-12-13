#!/usr/bin/env fish

# git pull

## Web
cd /app/web/
go mod download
go install tool
# bun install --frozen-lockfile
cd /app

exec fish
exit 0
