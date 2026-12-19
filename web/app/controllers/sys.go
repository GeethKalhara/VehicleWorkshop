package controllers

import (
	"net/http"

	"vwork/web/app/middleware"
	"vwork/web/views"
)

type SysDeps struct {
	Logger middleware.Middleware
}

func RegisterSysController(mux *http.ServeMux, deps SysDeps) {
	mux.Handle("GET /health", middleware.Chain(
		http.HandlerFunc(health),
		deps.Logger,
	))

	mux.Handle("GET /demo", middleware.Chain(
		http.HandlerFunc(demo),
		deps.Logger,
	))
}

func health(w http.ResponseWriter, r *http.Request) {
	w.WriteHeader(http.StatusOK)
	w.Write([]byte("ok"))
}

func demo(w http.ResponseWriter, r *http.Request) {
	views.Render(w, r, views.Demo(r.URL.RawPath))
}
