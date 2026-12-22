# 0005. Publish to GHCR and Docker Hub, same digest

- **Status:** Accepted
- **Date:** 2026-12-21

## Context

GHCR is the natural registry for a GitHub repo, since `GITHUB_TOKEN` can push to it without extra secrets. Google Cloud can't pull from GHCR, though, and Google Cloud is a candidate deployment target.

## Decision

`publish.yml` builds the prod image **once**, pushes it to GHCR, then copies that exact digest to Docker Hub with `docker buildx imagetools create`. Both registries get the same tags: `latest` on each merge to `main`, `X.Y.Z` for each `vX.Y.Z` tag.

## Consequences

- Both registries hold byte-identical images, so "the image on Docker Hub" and "the image on GHCR" always mean the same thing.
- One extra secret, `DOCKERHUB_TOKEN`, and one variable, `DOCKERHUB_USERNAME`.
- If Docker Hub is down, the publish fails after GHCR already has the image. Re-running the `dockerhub` job fixes it.

## Alternatives considered

- **Build twice, once per registry.** This risks two different images under one tag.
- **Docker Hub only.** This means giving up `GITHUB_TOKEN` auth and the image's link to the repo on GitHub.
