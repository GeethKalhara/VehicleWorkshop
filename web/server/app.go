package server

import (
	"context"
	"errors"
	"fmt"
	"log/slog"
	"net/http"
	"sync"
	"sync/atomic"
	"time"

	"vwork/web/server/controllers"
)

type listener struct {
	name     string
	critical bool // true: its death stops the app; false: app runs degraded
	serve    func() error
	shutdown func(context.Context) error
	close    func() error
}

type App struct {
	listeners []listener
	degraded  atomic.Bool
}

func NewServer() (*App, error) {
	mux := http.NewServeMux()
	controllers.RegisterSysController(mux, controllers.SysDeps{})

	ls, err := newListeners(mux) // dev or prod, chosen by build tag
	if err != nil {
		return nil, err
	}
	return &App{listeners: ls}, nil
}

func (app *App) Degraded() bool { return app.degraded.Load() }

type result struct {
	listener *listener
	err      error
}

func (app *App) ListenAndServe() error {
	results := make(chan result, len(app.listeners)) // buffered: no sender ever blocks

	for i := range app.listeners {
		listener := &app.listeners[i]
		go func() { results <- result{listener, listener.serve()} }()
	}

	for running := len(app.listeners); running > 0; running-- {
		result := <-results

		if errors.Is(result.err, http.ErrServerClosed) {
			continue // graceful shutdown in progress: keep draining
		}

		if result.listener.critical {
			slog.Error("critical listener died, shutting down", "listener", result.listener.name, "err", result.err)

			ctx, cancel := context.WithTimeout(context.Background(), 10*time.Second)
			_ = app.Shutdown(ctx)
			cancel()

         for running--; running > 0; running-- {
				<-results // wait for the others to stop
			}
			return fmt.Errorf("%s listener: %w", result.listener.name, result.err)
		}

		slog.Error("listener died, continuing degraded", "listener", result.listener.name, "err", result.err)
		app.degraded.Store(true)
	}
	return nil
}

func (app *App) Shutdown(ctx context.Context) error {
	errs := make([]error, len(app.listeners))
	var wg sync.WaitGroup

	for i := range app.listeners {
		wg.Go(func() {
			listener := &app.listeners[i]
			if errs[i] = listener.shutdown(ctx); errs[i] != nil {
				listener.close() // deadline hit: force-close remaining connections
			}
		})
	}

	wg.Wait()
	return errors.Join(errs...)
}
