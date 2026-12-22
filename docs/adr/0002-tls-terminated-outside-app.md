# 0002. Terminate TLS outside the app; serve plain HTTP

- **Status:** Accepted
- **Date:** 2026-12-19

## Context

An early version of the Go server ran HTTP, HTTPS, HTTP/2 and HTTP/3 listeners itself, with a "degraded" mode that kept serving if a non-critical listener failed. That meant certificates in the container, a development CA for local HTTP/3, and redirect logic. Every realistic deployment target (a reverse proxy on a VPS, Cloud Run, any managed load balancer) already terminates TLS and handles HTTP/2 and HTTP/3 for us.

## Decision

The app serves **plain HTTP/1.1 on `PORT` only**. TLS, HTTP/2, HTTP/3 and HTTP→HTTPS redirects belong to whatever sits in front of it.

## Consequences

- No certificates, keys or CA in the image or the repo.
- A single `http.Server`, so start-up and shutdown are trivial.
- The same image runs in dev, CI and production.
- The app must trust the proxy for client IP and scheme (`X-Forwarded-*`) once it needs them. Only trust those headers from the proxy.
- `Secure` cookies and HSTS still have to be set by the app or the proxy. Plain HTTP inside doesn't mean plain HTTP to the user.

## Alternatives considered

- **TLS in the app (`ListenAndServeTLS`, quic-go).** Duplicates what the platform does, and adds certificate handling to the image.
