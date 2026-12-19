package app

import (
	"context"
	"errors"
	"fmt"
	"log/slog"
	"net/http"
	"sync/atomic"
	"time"
)

type App struct {
	Listeners []Listener
	degraded  atomic.Bool
}

func (app *App) Degraded() bool {
	return app.degraded.Load()
}

func (app *App) ListenAndServe() error {
	errchan := make(chan ListenerError, len(app.Listeners))

	for _, l := range app.Listeners {
		go l.ListenAndServe(errchan)
	}

	for up := len(app.Listeners); up > 0; up-- {
		err := <-errchan

		if e := err.Unwrap(); e == nil || errors.Is(e, http.ErrServerClosed) {
			continue // graceful shutdown in progress: keep draining
		}

		if err.critical {
			slog.Error("critical listener died, shutting down", "listener", err.name, "err", err.Unwrap())

			ctx, cancel := context.WithTimeout(context.Background(), 10*time.Second)
			defer cancel()

			_ = app.Shutdown(ctx)
			for up--; up > 0; up-- {
				<-errchan // wait for the others to stop
			}
			return fmt.Errorf("%s listener: %w", err.name, err.Unwrap())
		}

		slog.Error("listener died, continuing degraded", "listener", err.name, "err", err.Unwrap())
		app.degraded.Store(true)
	}

	return nil
}

func (app *App) Shutdown(ctx context.Context) error {
	errchan := make(chan error, len(app.Listeners))
	var err error = nil

	for _, l := range app.Listeners {
		go l.Shutdown(ctx, errchan)
	}

	for i := len(app.Listeners); i > 0; i-- {
		err = errors.Join(err, <-errchan)
	}
	return err
}
