package middleware

import (
	"log/slog"
	"net/http"
	"time"
)

// temporary, remove and use a properone that uses the infrastructure Logger
func Logger() Middleware {
	return func(next http.Handler) http.Handler {
		return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
			start := time.Now()
			next.ServeHTTP(w, r)
			slog.Info("vwork-web", "method", r.Method, "path", r.URL.Path, "time", time.Since(start))
		})
	}
}
