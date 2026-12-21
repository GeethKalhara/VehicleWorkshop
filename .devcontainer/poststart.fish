#!/usr/bin/env fish

## Git
git pull

## Web
cd /app/web/

if command -q go
   go mod download
   go install tool
end

if command -q bun
   bun install --frozen-lockfile
end

cd /app
exit 0
