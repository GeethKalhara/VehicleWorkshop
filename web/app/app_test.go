package app

import (
	"context"
	"errors"
	"net/http"
	"sync"
	"sync/atomic"
	"testing"
	"time"
)

// serving is a fake listener that behaves like a real server: serve blocks
// until shutdown (or close) is called, then returns http.ErrServerClosed.
type serving struct {
	stopped     chan struct{}
	once        sync.Once
	shutdowns   atomic.Int32
	shutdownErr error
}

func newServing() *serving { return &serving{stopped: make(chan struct{})} }

func (s *serving) stop() { s.once.Do(func() { close(s.stopped) }) }

func (s *serving) listener(name string, critical bool) Listener {
	return Listener{
		name:     name,
		critical: critical,
		serve:    func() error { <-s.stopped; return http.ErrServerClosed },
		shutdown: func(context.Context) error { s.shutdowns.Add(1); s.stop(); return s.shutdownErr },
		close:    func() error { s.stop(); return nil },
	}
}

// failing is a fake listener whose serve returns err immediately, as if the
// port could not be bound.
func failing(name string, critical bool, err error) Listener {
	return Listener{
		name:     name,
		critical: critical,
		serve:    func() error { return err },
		shutdown: func(context.Context) error { return nil },
		close:    func() error { return nil },
	}
}

// start runs app.ListenAndServe in the background and returns its result channel.
func start(app *App) <-chan error {
	done := make(chan error, 1)
	go func() { done <- app.ListenAndServe() }()
	return done
}

// eventually polls cond until it holds or the timeout passes.
func eventually(t *testing.T, cond func() bool, msg string) {
	t.Helper()
	deadline := time.Now().Add(time.Second)
	for !cond() {
		if time.Now().After(deadline) {
			t.Fatal(msg)
		}
		time.Sleep(5 * time.Millisecond)
	}
}

// stillRunning fails the test if ListenAndServe returns within a short window.
func stillRunning(t *testing.T, done <-chan error) {
	t.Helper()
	select {
	case err := <-done:
		t.Fatalf("ListenAndServe returned early: %v", err)
	case <-time.After(50 * time.Millisecond):
	}
}

func TestApp_ListenAndServe_NoListeners(t *testing.T) {
	app := &App{}
	if err := receive(t, start(app)); err != nil {
		t.Errorf("err = %v, want nil", err)
	}
}

func TestApp_ListenAndServe_CleanShutdown(t *testing.T) {
	https, http3 := newServing(), newServing()
	app := &App{Listeners: []Listener{
		https.listener("https", true),
		http3.listener("http3", false),
	}}

	done := start(app)
	stillRunning(t, done)

	if err := app.Shutdown(context.Background()); err != nil {
		t.Fatalf("Shutdown: %v", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil after graceful shutdown", err)
	}
	if app.Degraded() {
		t.Error("Degraded() = true after a clean shutdown")
	}
}

func TestApp_ListenAndServe_NonCriticalFailureDegrades(t *testing.T) {
	https := newServing()
	app := &App{Listeners: []Listener{
		https.listener("https", true),
		failing("http3", false, errServe),
	}}

	done := start(app)
	eventually(t, app.Degraded, "app never became degraded")
	stillRunning(t, done) // still serving on the critical listener

	if n := https.shutdowns.Load(); n != 0 {
		t.Errorf("critical listener shut down %d times, want 0 (degraded must keep serving)", n)
	}

	if err := app.Shutdown(context.Background()); err != nil {
		t.Fatalf("Shutdown: %v", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil", err)
	}
}

func TestApp_ListenAndServe_CriticalFailureStopsEverything(t *testing.T) {
	http3 := newServing()
	app := &App{Listeners: []Listener{
		failing("https", true, errServe),
		http3.listener("http3", false),
	}}

	err := receive(t, start(app))

	if !errors.Is(err, errServe) {
		t.Errorf("err = %v, want it to wrap %v", err, errServe)
	}
	if n := http3.shutdowns.Load(); n != 1 {
		t.Errorf("other listener shut down %d times, want 1", n)
	}
	if app.Degraded() {
		t.Error("Degraded() = true; a critical failure stops the app, it doesn't degrade it")
	}
}

func TestApp_ListenAndServe_ServeReturningNilIsCleanStop(t *testing.T) {
	app := &App{Listeners: []Listener{
		{
			name:     "https",
			critical: true,
			serve:    func() error { return nil },
			shutdown: func(context.Context) error { return nil },
			close:    func() error { return nil },
		},
	}}

	if err := receive(t, start(app)); err != nil {
		t.Errorf("err = %v, want nil: a nil serve result is a clean stop, not a failure", err)
	}
	if app.Degraded() {
		t.Error("Degraded() = true for a clean stop")
	}
}

func TestApp_Shutdown_JoinsErrors(t *testing.T) {
	a, b := newServing(), newServing()
	a.shutdownErr, b.shutdownErr = errShutdown, context.DeadlineExceeded
	app := &App{Listeners: []Listener{a.listener("a", true), b.listener("b", false)}}

	err := app.Shutdown(context.Background())

	for _, want := range []error{errShutdown, context.DeadlineExceeded} {
		if !errors.Is(err, want) {
			t.Errorf("err = %v, want it to contain %v", err, want)
		}
	}
	if a.shutdowns.Load() != 1 || b.shutdowns.Load() != 1 {
		t.Error("Shutdown must call every listener's shutdown exactly once")
	}
}

func TestApp_Shutdown_NoErrors(t *testing.T) {
	a, b := newServing(), newServing()
	app := &App{Listeners: []Listener{a.listener("a", true), b.listener("b", false)}}

	if err := app.Shutdown(context.Background()); err != nil {
		t.Errorf("err = %v, want nil", err)
	}
}
