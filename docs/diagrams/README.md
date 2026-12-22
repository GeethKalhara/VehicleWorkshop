# Diagrams

Design diagrams for vwork, drawn in [draw.io](https://www.drawio.com).

| Diagram | Pages |
| --- | --- |
| ER | the data model |
| Use cases | Vehicle Owner (Customer) · Front Desk (Service Advisor) · Technician (Mechanic) · Supervisor · Admin (Garage Owner) |
| Class | domain classes |
| Activity | main workflows |
| State machine | Vehicle · Staff · Appointment · Job · Quotation & Invoice · Supplier Bill |

## Format: `.drawio.svg`

Store each diagram page as a **`.drawio.svg`** file. It's an SVG with the draw.io source embedded, which gives you both:

- GitHub renders it like any image, so docs can embed it: `![Job states](diagrams/state-job.drawio.svg)`.
- draw.io (desktop, web, or the VS Code *Draw.io Integration* extension) opens and edits it directly. There's no separate source file to keep in sync.

To make one: in draw.io, select the page → *File → Export as → SVG*, tick **Include a copy of my diagram**, and save with the `.drawio.svg` extension. Export one file per page, because GitHub only renders the first page of a multi-page file.

Naming: `<kind>-<subject>.drawio.svg`, lowercase, no spaces:

```text
er.drawio.svg
usecase-customer.drawio.svg    usecase-front-desk.drawio.svg   usecase-technician.drawio.svg
usecase-supervisor.drawio.svg  usecase-admin.drawio.svg
class.drawio.svg
activity-<flow>.drawio.svg
state-vehicle.drawio.svg   state-staff.drawio.svg   state-appointment.drawio.svg
state-job.drawio.svg       state-quotation-invoice.drawio.svg   state-supplier-bill.drawio.svg
```

## Small diagrams: Mermaid

Flowcharts and sequence diagrams that explain **code** (request flow, CI flow) are written in Mermaid inside the Markdown itself, as in [architecture.md](../architecture.md) and [ci-cd.md](../ci-cd.md). They change with the code, they diff as text, and GitHub renders them. Use draw.io for the design diagrams above, which are too large and too hand-laid-out for Mermaid.
