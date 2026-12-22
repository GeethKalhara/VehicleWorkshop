# Notifier

> **Status:** interface only. No provider chosen.

## Purpose

Sends notifications to people outside the browser: appointment status, job status, invoices and payment details, quotation requests. See the use case diagrams' *Notification Module* in [diagrams/](../diagrams/README.md).

---

## 🔌 Interface

`core/infrastructure/notifier/notifier.go`:

```go
type Notifier interface {
	Send(ctx context.Context, to string, title string, msg string) error
}
```

One implementation per channel (email, SMS). The caller picks the channel by picking the implementation, or a composite that fans out to several.

---

## 📁 Files in `core/infrastructure/notifier/`

```text
core/infrastructure/notifier/
├── notifier.go    interface
├── email.go       (planned)
└── sms.go         (planned)
```

Message templates belong to the module that sends them, not here. The notifier only delivers.

---

## ⏱️ Delivery

There's no separate worker process in the Go version: slow sends run in goroutines. Before implementing, decide:

| Question | Why it matters |
| --- | --- |
| Does a request wait for the send? | a slow provider shouldn't slow down page loads |
| What happens to in-flight sends on shutdown? | `RunServer` drains HTTP for 10 s, but goroutines outside a request aren't covered |
| Are sends logged and retried? | an unsent invoice is a business problem, not just a log line |

The planned `NotificationLog` table records each send, with its channels as a bitmask.

---

## ⚙️ Configuration

Provider credentials will be secrets (`*_FILE`). Add them to [configuration.md](../configuration.md) when the provider is chosen.
