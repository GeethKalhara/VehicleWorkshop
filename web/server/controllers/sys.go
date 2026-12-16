package controllers

import (
	"net/http"
	"vwork/web/server/middleware"
	"vwork/web/views"
)

type SysDeps struct {
}

func RegisterSysController(mux *http.ServeMux, deps SysDeps) {

	logger := middleware.Logger("System Controller")

	mux.Handle("GET /health", middleware.Chain(
		http.HandlerFunc(health),
		logger,
	))

	mux.Handle("GET /demo", middleware.Chain(
		http.HandlerFunc(demo),
		logger,
	))
}

func health(w http.ResponseWriter, r *http.Request) {
	w.WriteHeader(http.StatusOK)
	w.Write([]byte("ok"))
}

func demo(w http.ResponseWriter, r *http.Request) {
	views.Render(w, r, views.Demo(r.URL.RawPath))
}
