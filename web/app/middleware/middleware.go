package middleware

import (
	"net/http"
	"slices"
)

type Middleware func(http.Handler) http.Handler

func Chain(handler http.Handler, chain ...Middleware) http.Handler {
	for _, c := range slices.Backward(chain) {
		handler = c(handler)
	}
	return handler
}
