//go:build integration

package app

import (
	"context"
	"errors"
	"io"
	"net"
	"net/http"
	"syscall"
	"testing"
	"time"
)

// realListener starts a real http.Server on a free loopback port and wraps it
// as a Listener. It returns the listener and the base URL to reach it.
func realListener(t *testing.T, name string, critical bool, h http.Handler) (Listener, string) {
	t.Helper()

	ln, err := net.Listen("tcp", "127.0.0.1:0") // port 0: the OS picks a free port
	if err != nil {
		t.Fatalf("listen: %v", err)
	}
	srv := &http.Server{Handler: withPing(h), ReadHeaderTimeout: time.Second}
	t.Cleanup(func() { srv.Close() })

	return Listener{
		name:     name,
		critical: critical,
		serve:    func() error { return srv.Serve(ln) },
		shutdown: srv.Shutdown,
		close:    srv.Close,
	}, "http://" + ln.Addr().String()
}

// occupiedListener returns a Listener whose port is already taken, so serve
// fails with EADDRINUSE exactly like a real misconfigured deployment.
func occupiedListener(t *testing.T, name string, critical bool) Listener {
	t.Helper()

	blocker, err := net.Listen("tcp", "127.0.0.1:0")
	if err != nil {
		t.Fatalf("listen: %v", err)
	}
	t.Cleanup(func() { blocker.Close() })

	srv := &http.Server{Addr: blocker.Addr().String(), ReadHeaderTimeout: time.Second}
	return Listener{
		name:     name,
		critical: critical,
		serve:    srv.ListenAndServe,
		shutdown: srv.Shutdown,
		close:    srv.Close,
	}
}

var client = &http.Client{Timeout: 2 * time.Second}

func get(t *testing.T, url string) (int, string) {
	t.Helper()
	res, err := client.Get(url)
	if err != nil {
		t.Fatalf("GET %s: %v", url, err)
	}
	defer res.Body.Close()
	body, _ := io.ReadAll(res.Body)
	return res.StatusCode, string(body)
}

// waitUntilServing retries until the server answers; Serve starts asynchronously.
func waitUntilServing(t *testing.T, url string) {
	t.Helper()
	eventually(t, func() bool {
		res, err := client.Get(url + "/ping")
		if err != nil {
			return false
		}
		res.Body.Close()
		return true
	}, "server never started answering")
}

// withPing answers /ping immediately so tests can wait for readiness without
// entering a deliberately slow handler.
func withPing(h http.Handler) http.Handler {
	mux := http.NewServeMux()
	mux.HandleFunc("/ping", func(w http.ResponseWriter, r *http.Request) {})
	mux.Handle("/", h)
	return mux
}

var ok = http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
	w.Write([]byte("ok"))
})

func TestIntegration_ServesThenShutsDown(t *testing.T) {
	l, url := realListener(t, "http", true, ok)
	app := &App{Listeners: []Listener{l}}

	done := start(app)
	waitUntilServing(t, url)

	if code, body := get(t, url); code != http.StatusOK || body != "ok" {
		t.Fatalf("GET = %d %q, want 200 \"ok\"", code, body)
	}

	if err := app.Shutdown(context.Background()); err != nil {
		t.Fatalf("Shutdown: %v", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil", err)
	}

	if _, err := client.Get(url); err == nil {
		t.Error("server still accepted connections after shutdown")
	}
}

func TestIntegration_GracefulShutdownFinishesInflightRequest(t *testing.T) {
	entered := make(chan struct{})
	release := make(chan struct{})
	slow := http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		close(entered)
		<-release
		w.Write([]byte("finished"))
	})

	l, url := realListener(t, "http", true, slow)
	app := &App{Listeners: []Listener{l}}
	done := start(app)

	// Start a request and wait until the handler is running.
	type resp struct {
		code int
		body string
		err  error
	}
	result := make(chan resp, 1)
	waitUntilServing(t, url)
	go func() {
		res, err := client.Get(url)
		if err != nil {
			result <- resp{err: err}
			return
		}
		defer res.Body.Close()
		b, _ := io.ReadAll(res.Body)
		result <- resp{code: res.StatusCode, body: string(b)}
	}()
	receive(t, entered)

	// Begin shutdown while the request is still in progress.
	shutdownErr := make(chan error, 1)
	go func() { shutdownErr <- app.Shutdown(context.Background()) }()

	select {
	case err := <-shutdownErr:
		t.Fatalf("Shutdown returned (%v) before the in-flight request finished", err)
	case <-time.After(100 * time.Millisecond):
	}

	close(release) // let the handler finish

	r := receive(t, result)
	if r.err != nil || r.code != http.StatusOK || r.body != "finished" {
		t.Errorf("in-flight request = %d %q (err %v), want 200 \"finished\"", r.code, r.body, r.err)
	}
	if err := receive(t, shutdownErr); err != nil {
		t.Errorf("Shutdown = %v, want nil", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil", err)
	}
}

func TestIntegration_ShutdownDeadlineForcesClose(t *testing.T) {
	entered := make(chan struct{})
	hang := http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		close(entered)
		<-r.Context().Done() // only ends when the connection is force-closed
	})

	l, url := realListener(t, "http", true, hang)
	app := &App{Listeners: []Listener{l}}
	done := start(app)
	waitUntilServing(t, url)

	go client.Get(url)
	receive(t, entered)

	ctx, cancel := context.WithTimeout(context.Background(), 100*time.Millisecond)
	defer cancel()

	err := app.Shutdown(ctx)
	if !errors.Is(err, context.DeadlineExceeded) {
		t.Errorf("Shutdown = %v, want context.DeadlineExceeded", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil after forced close", err)
	}
}

func TestIntegration_CriticalPortInUseFails(t *testing.T) {
	app := &App{Listeners: []Listener{occupiedListener(t, "https", true)}}

	err := receive(t, start(app))

	if !errors.Is(err, syscall.EADDRINUSE) {
		t.Errorf("err = %v, want it to wrap EADDRINUSE", err)
	}
}

func TestIntegration_NonCriticalPortInUseDegrades(t *testing.T) {
	l, url := realListener(t, "https", true, ok)
	app := &App{Listeners: []Listener{l, occupiedListener(t, "http3", false)}}

	done := start(app)
	eventually(t, app.Degraded, "app never became degraded")

	if code, _ := get(t, url); code != http.StatusOK {
		t.Errorf("critical listener GET = %d, want 200 while degraded", code)
	}

	if err := app.Shutdown(context.Background()); err != nil {
		t.Fatalf("Shutdown: %v", err)
	}
	if err := receive(t, done); err != nil {
		t.Errorf("ListenAndServe = %v, want nil", err)
	}
}
