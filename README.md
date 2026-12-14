# vwork - Vehicle Workshop Management System

## Common commands

### Lines of Code
```sh
cloc . --exclude-dir=.git,node_modules --fullpath --not-match-d='(^|/)(dist|_templ.go)(/|$)'
```

### Docker logs
```sh
FILES="-f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env"
docker compose $FILES logs -f web
```

### E2E tests
```sh
FILES="-f .docker/docker-compose.yaml -f .docker/docker-compose.dev.yaml --env-file .docker/.env"
docker compose $FILES --profile test run --rm --no-deps test
```
