package middleware

import (
	"slices"
	"log"
	"net/http"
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
func Logger(name string) Middleware {
   return func (next http.Handler) http.Handler {
      return http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
         start := time.Now()
         next.ServeHTTP(w, r)
         log.Printf("%s %s %s", r.Method, r.URL.Path, time.Since(start))
      })
   }
}
