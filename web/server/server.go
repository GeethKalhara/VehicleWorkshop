package server

import (
	"net/http"
	"time"
	"vwork/web/server/controllers"
)

func CreateServer() (*http.Server, error) {
	mux := http.NewServeMux()

	controllers.RegisterSysController(mux, controllers.SysDeps{})

	server := &http.Server{
		Addr:           ":80",
		Handler:        mux,
		ReadTimeout:    10 * time.Second,
		IdleTimeout:    60 * time.Second,
		MaxHeaderBytes: 1 << 20,
	}
	return server, nil
}

func RunServer(server *http.Server) error {
	if err := server.ListenAndServe(); err != nil {
		return err
	}
	return nil
}
