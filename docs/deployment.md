# Deployment

> **Status:** the deployment target isn't chosen yet. This page covers what any target needs from the image. Add a section per target once one is picked.

---

## 📦 What you deploy

One image, published by [CI](ci-cd.md#-images-and-tags):

```text
docker.io/5n33ra/vwork-web:<version>      # for platforms that can't pull from GHCR (e.g. Google Cloud)
ghcr.io/sneera-p/vwork-web:<version>
```

Both are the same digest. Pin a version tag, or better, the digest. Avoid `latest` in production.

---

## 📜 Runtime contract

Whatever runs the image must provide:

| Need | Detail |
| --- | --- |
| **Port** | the app listens on plain HTTP on `PORT` (default `80`) on all interfaces |
| **TLS** | terminated **in front of** the container: a reverse proxy, a load balancer or the platform's ingress. The app never sees HTTPS. |
| **Config** | the variables in [configuration.md](configuration.md#-variable-reference). Never set `APP_ENV` in production. |
| **Secrets** | `DB_PASSWORD`, `CACHE_PASSWORD`, `CSRF_KEY`, preferably as files via `NAME_FILE` |
| **Health** | `GET /health` → `200 ok`. Inside the container: `/usr/bin/server healthcheck` (exit 0/1). The image's `HEALTHCHECK` already uses it. |
| **Stop signal** | `SIGTERM`; the server drains for up to 10 s. Give the platform a stop timeout above 10 s. |
| **User** | runs as distroless `nonroot` (UID/GID 65532). Mounted volumes, such as the filestore at `FILE_STORE_PATH`, must be writable by that UID. |
| **Filesystem** | the image holds only `/usr/bin/server`. There's no shell, so debugging happens from outside. |
| **Backing services** | PostgreSQL and Valkey, reachable from the container ([infrastructure/](infrastructure/README.md)) |

---

## 🧪 Run the prod image locally

```sh
cp web/.env.example web/.env      # then edit: remove APP_ENV, set real-looking values
docker compose -f .docker/docker-compose.yaml --env-file .docker/.env up --build web
curl -i http://localhost/health
```

---

## 🎯 Targets

_To be decided._ For each candidate, write down:

- where TLS terminates, and how certificates are issued and renewed;
- where Postgres and Valkey run, and how the app authenticates to them;
- how secrets reach the container (`*_FILE` mounts, the platform's secret manager);
- where the filestore volume lives and how it's backed up;
- how a new version is rolled out and rolled back.
