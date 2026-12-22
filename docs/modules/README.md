# Modules

Business modules live in `core/modules/<name>/`. Each one gets a doc here, `docs/modules/<name>.md`, when it's created.

> **Status:** no modules exist yet.

## Planned

Taken from the use case diagrams ([diagrams/](../diagrams/README.md)):

| Module | Covers |
| --- | --- |
| Identity | registration, login/logout, profiles, staff accounts, roles |
| Customer / Vehicle | vehicle owners, vehicles, ownership changes |
| Appointment | create, modify, cancel, confirm, reschedule |
| Job | check-in, jobs, assignment, quotations, QA, escalation |
| Billing | invoices, payments |
| Inventory | parts, suppliers, supplier orders |
| Notification | what to notify whom, and when (delivery is the [notifier](../infrastructure/notifier.md)) |
| Configuration | system settings, backups, export |

## Rules

- A module exposes **one facade**. Nothing outside the module uses anything else from it.
- Internals go in `core/modules/<name>/internal/`, and the Go compiler rejects imports of them from anywhere outside `core/modules/<name>/`.
- A module receives infrastructure **interfaces** through its constructor. It never constructs a database or cache itself.
- A module may call another module's facade. It may never touch that module's tables directly.
- State transitions follow the state machine diagrams (vehicle, staff, appointment, job, quotation/invoice, supplier bill).

## Template

```markdown
# <Module>

## Purpose
## Facade        (methods, inputs, errors)
## Data          (tables it owns, link to the ER diagram)
## States        (link to its state machine diagram)
## Depends on    (other facades, infrastructure)
## Permissions   (which roles can call what)
```
