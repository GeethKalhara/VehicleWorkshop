//go:build dev

package app

import (
	"net/http"
	"time"
)

func NewListeners(mux http.Handler) ([]Listener, error) {
	dev := &http.Server{
		Addr:              ":80",
		Handler:           mux,
		ReadHeaderTimeout: 5 * time.Second,
		IdleTimeout:       60 * time.Second,
		MaxHeaderBytes:    1 << 20,
	}

	return []Listener{
		{
			name:     "http",
			critical: true,
			serve:    dev.ListenAndServe,
			shutdown: dev.Shutdown,
			close:    dev.Close,
		},
	}, nil
}
