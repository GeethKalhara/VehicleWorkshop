package notifier

import "context"

type Notifier interface {
   Send(ctx context.Context, to string, title string, msg string) error
}
