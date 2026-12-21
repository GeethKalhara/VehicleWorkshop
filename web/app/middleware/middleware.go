package middleware

import (
	"log"
	"log/slog"
	"net/http"
	"slices"
	"time"
)

type Middleware func(http.Handler) http.Handler

func Chain(handler http.Handler, chain ...Middleware) http.Handler {
   for _, c := range slices.Backward(chain) {
      handler = c(handler)
   }
   return handler
}

// temporary, remove and use a properone that uses the infrastructure Logger
func Logger() Middleware {
   return func (next http.Handler) http.Handler {
      return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
         start := time.Now()
         next.ServeHTTP(w, r)
         log.Printf("%s %s %s", r.Method, r.URL.Path, time.Since(start))
         slog.Info("Logging", "method", r.Method, "path", r.URL.Path, "time", time.Since(start))
      })
   }
}
