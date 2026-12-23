# 🔧 vwork: Vehicle Workshop Management System

vwork runs a vehicle workshop: customers book appointments for their vehicles, and staff manage those appointments, jobs, quotations and payments.

The server is written in [Go](https://go.dev/doc/tutorial/getting-started) with [Templ](https://templ.guide) views, built by our team as an academic group project.

**Built with:**

- [Go](https://go.dev/doc/tutorial/getting-started) 1.27
- [Templ](https://templ.guide/)
- [Bun](https://bun.com/) (TypeScript + CSS)
- [PostgreSQL](https://www.postgresql.org/)
- [Valkey](https://valkey.io/)
- [PayHere](https://www.payhere.lk/)
- [NotifyLK](https://www.notify.lk/)
- [Playwright](https://playwright.dev/)
- [Grafana/k6](https://k6.io/)

---

## 🚀 Quick start

**You need:**

- [Docker](https://docs.docker.com/get-docker/). On Windows and macOS this means Docker Desktop, and it must be **running**.
- [VS Code](https://code.visualstudio.com/) with the **Dev Containers** extension.
- A `~/.gitconfig` and a `~/.ssh` folder on your machine. Both are mounted into the container.

**Then:**

1. Clone the repository and open the folder in VS Code.
2. Run **Dev Containers: Reopen in Container** and pick **web**.
3. Wait for the first build. It takes a few minutes the first time and seconds after that.
4. Open **<http://localhost/health>**. It should answer `ok`.

Full setup, including the **test** container: [docs/getting-started.md](docs/getting-started.md).
Something broken? Check [docs/troubleshoot.md](docs/troubleshoot.md) first.

---

## 🗂️ What's where

```text
vwork/
├── core/               shared Go module (vwork/core)
│   ├── infrastructure/ database, cache, filestore, notifier (each with its own setup files)
│   └── modules/        business modules (planned)
├── web/                the website (vwork/web): server, controllers, views, static assets, tests
├── docs/               documentation
├── .docker/            Compose files and pinned image versions
├── .devcontainer/      VS Code dev containers (web, web-test)
└── .github/            CI/CD workflows and the scripts they run
```

---

## 📚 Documentation

| Read this | When you want to |
| --- | --- |
| [Getting started](docs/getting-started.md) | set up the dev containers |
| [Architecture](docs/architecture.md) | understand how the pieces fit |
| [Development](docs/development.md) | add a route, view, middleware or static asset |
| [Configuration](docs/configuration.md) | see every environment variable and where secrets go |
| [Testing](docs/testing.md) | run unit, integration, e2e and load tests |
| [CI/CD](docs/ci-cd.md) | understand branches, checks, releases and images |
| [Contributing](docs/CONTRIBUTING.md) | open a pull request |
| [All docs](docs/README.md) | browse everything else (infrastructure, decisions, diagrams) |

Project status lives in [PROGRESS.md](PROGRESS.md), not here.
