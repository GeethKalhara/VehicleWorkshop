//go:build dev

package server

import (
	"net/http"
	"time"
)

func newListeners(mux http.Handler) ([]listener, error) {
	dev := &http.Server{
		Addr:              ":80",
		Handler:           mux,
		ReadHeaderTimeout: 5 * time.Second,
		IdleTimeout:       60 * time.Second,
		MaxHeaderBytes:    1 << 20,
	}

	return []listener{
		{name: "http", critical: true, serve: dev.ListenAndServe, shutdown: dev.Shutdown, close: dev.Close},
	}, nil
}
