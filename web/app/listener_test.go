package app

import (
	"context"
	"errors"
	"net/http"
	"testing"
	"time"
)

var (
	errServe    = errors.New("serve failed")
	errShutdown = errors.New("shutdown failed")
	errClose    = errors.New("close failed")
)

// fakeListener builds a Listener whose funcs return the given errors and
// count how often they were called.
type fakeListener struct {
	Listener
	shutdownCalls int
	closeCalls    int
}

func newFake(name string, critical bool, serveErr, shutdownErr, closeErr error) *fakeListener {
	f := &fakeListener{}
	f.Listener = Listener{
		name:     name,
		critical: critical,
		serve:    func() error { return serveErr },
		shutdown: func(context.Context) error { f.shutdownCalls++; return shutdownErr },
		close:    func() error { f.closeCalls++; return closeErr },
	}
	return f
}

// receive reads one value or fails the test instead of hanging forever.
func receive[T any](t *testing.T, ch <-chan T) T {
	t.Helper()
	select {
	case v := <-ch:
		return v
	case <-time.After(time.Second):
		t.Fatal("timed out waiting for channel send")
		var zero T
		return zero
	}
}

func TestListenerError_Error(t *testing.T) {
	tests := []struct {
		name string
		err  *ListenerError
		want string
	}{
		{"wraps message", &ListenerError{name: "https", err: errServe}, "https: serve failed"},
		{"nil error", &ListenerError{name: "http3"}, "http3: stopped"},
	}
	for _, tt := range tests {
		t.Run(tt.name, func(t *testing.T) {
			if got := tt.err.Error(); got != tt.want {
				t.Errorf("Error() = %q, want %q", got, tt.want)
			}
		})
	}
}

func TestListenerError_Unwrap(t *testing.T) {
	var err error = &ListenerError{name: "https", err: http.ErrServerClosed}

	if !errors.Is(err, http.ErrServerClosed) {
		t.Error("errors.Is should see the wrapped http.ErrServerClosed")
	}
	if errors.Is(err, errServe) {
		t.Error("errors.Is matched an unrelated error")
	}
}

func TestListener_ListenAndServe(t *testing.T) {
	tests := []struct {
		name     string
		critical bool
		serveErr error
	}{
		{"critical listener fails", true, errServe},
		{"degradable listener fails", false, errServe},
		{"graceful close", true, http.ErrServerClosed},
		{"serve returns nil", false, nil}, // must still report, or App's counter hangs
	}
	for _, tt := range tests {
		t.Run(tt.name, func(t *testing.T) {
			l := newFake("test", tt.critical, tt.serveErr, nil, nil)
			ch := make(chan ListenerError, 1)

			go l.ListenAndServe(ch)
			got := receive(t, ch)

			if got.name != "test" {
				t.Errorf("name = %q, want %q", got.name, "test")
			}
			if got.critical != tt.critical {
				t.Errorf("critical = %v, want %v", got.critical, tt.critical)
			}
			if !errors.Is(got.err, tt.serveErr) || (tt.serveErr == nil && got.err != nil) {
				t.Errorf("err = %v, want %v", got.err, tt.serveErr)
			}
		})
	}
}

func TestListener_Shutdown(t *testing.T) {
	tests := []struct {
		name        string
		shutdownErr error
		closeErr    error
		wantClose   int     // how often close must be called
		wantErrs    []error // errors that must be in the result (errors.Is)
	}{
		{"clean shutdown", nil, nil, 0, nil},
		{"shutdown fails, close succeeds", errShutdown, nil, 1, []error{errShutdown}},
		{"shutdown and close fail", errShutdown, errClose, 1, []error{errShutdown, errClose}},
		{"deadline exceeded", context.DeadlineExceeded, nil, 1, []error{context.DeadlineExceeded}},
	}
	for _, tt := range tests {
		t.Run(tt.name, func(t *testing.T) {
			l := newFake("test", true, nil, tt.shutdownErr, tt.closeErr)
			ch := make(chan error, 1)

			go l.Shutdown(context.Background(), ch)
			got := receive(t, ch)

			if l.shutdownCalls != 1 {
				t.Errorf("shutdown called %d times, want 1", l.shutdownCalls)
			}
			if l.closeCalls != tt.wantClose {
				t.Errorf("close called %d times, want %d", l.closeCalls, tt.wantClose)
			}
			if len(tt.wantErrs) == 0 && got != nil {
				t.Errorf("err = %v, want nil", got)
			}
			for _, want := range tt.wantErrs {
				if !errors.Is(got, want) {
					t.Errorf("err = %v, want it to contain %v", got, want)
				}
			}
		})
	}
}

func TestListener_Shutdown_PassesContext(t *testing.T) {
	type key struct{}
	ctx := context.WithValue(context.Background(), key{}, "marker")

	var seen context.Context
	l := &Listener{
		name:     "test",
		shutdown: func(c context.Context) error { seen = c; return nil },
		close:    func() error { return nil },
	}
	ch := make(chan error, 1)

	l.Shutdown(ctx, ch)
	receive(t, ch)

	if seen == nil || seen.Value(key{}) != "marker" {
		t.Error("Shutdown did not pass its context to the shutdown func")
	}
}
