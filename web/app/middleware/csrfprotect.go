package middleware

import "net/http"

func CsrfProtect () Middleware {
   protection := http.NewCrossOriginProtection()
   return func(next http.Handler) http.Handler {
      return protection.Handler(next)
   }
}
