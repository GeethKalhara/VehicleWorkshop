//go:build !dev

package server

import (
	"crypto/tls"
	"fmt"
	"net/http"
	"os"
	"time"

	"github.com/quic-go/quic-go/http3"
)

func newListeners(mux http.Handler) ([]listener, error) {
	tlsConf, err := loadTLSConfig()
	if err != nil {
		return nil, err
	}

	quic := &http3.Server{
		Addr:              ":443",
		Handler:           mux,
		TLSConfig:         tlsConf,
		ReadHeaderTimeout: 10 * time.Second,
		IdleTimeout:       60 * time.Second,
		MaxHeaderBytes:    1 << 20,
	}

	tcp := &http.Server{
		Addr: ":443",
		Handler: http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
			quic .SetQUICHeaders(w.Header()) // Advertise HTTP/3 on every HTTP/1.1 and HTTP/2 response, or browsers never try it.
			mux.ServeHTTP(w, r)
		}),
		TLSConfig:         tlsConf,
		ReadHeaderTimeout: 5 * time.Second,
		ReadTimeout:       10 * time.Second,
		IdleTimeout:       60 * time.Second,
		MaxHeaderBytes:    1 << 20,
	}

	redirect := &http.Server{
		Addr:              ":80",
		ReadHeaderTimeout: 5 * time.Second,
		Handler: http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
			http.Redirect(w, r, "https://"+r.Host+r.URL.RequestURI(), http.StatusMovedPermanently)
		}),
	}

	return []listener{
		{name: "https", critical: true, serve: func() error { return tcp.ListenAndServeTLS("", "") }, shutdown: tcp.Shutdown, close: tcp.Close},
		{name: "http3", critical: false, serve: quic.ListenAndServe, shutdown: quic.Shutdown, close: quic.Close},
		{name: "redirect", critical: false, serve: redirect.ListenAndServe, shutdown: redirect.Shutdown, close: redirect.Close},
	}, nil
}

func loadTLSConfig() (*tls.Config, error) {
   certFile := os.Getenv("TLS_CERT_FILE")
   if certFile == "" {
		return nil, fmt.Errorf("TLS_CERT_FILE must be set")
	}

   keyFile := os.Getenv("TLS_KEY_FILE")
   if keyFile == "" {
		return nil, fmt.Errorf("TLS_KEY_FILE must be set")
	}

	cert, err := tls.LoadX509KeyPair(certFile, keyFile)
	if err != nil {
		return nil, fmt.Errorf("load TLS key pair: %w", err)
	}
	return &tls.Config{Certificates: []tls.Certificate{cert}, MinVersion: tls.VersionTLS12}, nil
}
