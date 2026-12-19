package app

import (
	"context"
	"errors"
	"log/slog"
)

type ListenerError struct {
	err      error
	critical bool // true: this stops the app; false: app runs degraded
	name     string
}

func (e *ListenerError) Error() string {
	if e.err == nil {
		return e.name + ": stopped"
	}
	return e.name + ": " + e.err.Error()
}

func (e *ListenerError) Unwrap() error {
	return e.err // lets errors.Is see through it
}

type Listener struct {
	name     string
	critical bool // true: its death stops the app; false: app runs degraded
	serve    func() error
	shutdown func(context.Context) error
	close    func() error
}

func (l *Listener) ListenAndServe(errchan chan<- ListenerError) {
	slog.Info("Starting Listener", "name", l.name)
	errchan <- ListenerError{
		err:      l.serve(),
		critical: l.critical,
		name:     l.name,
	}
}

func (l *Listener) Shutdown(ctx context.Context, errchan chan<- error) {
	slog.Info("Stopping Listener", "name", l.name)
	err := l.shutdown(ctx)
	if err != nil {
		if e := l.close(); e != nil {
			err = errors.Join(err, e)
		}
	}
	errchan <- err
}
