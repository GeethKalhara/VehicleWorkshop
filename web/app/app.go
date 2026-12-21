package app

import (
	"context"
	"errors"
	"log"
	"net"
	"net/http"
	"os"
	"os/signal"
	"syscall"
	"time"
	"vwork/web/app/controllers"
	"vwork/web/app/middleware"
)

func CreateServer(port string) (*http.Server, error) {
	mux := http.NewServeMux()

   // register infrastructure (Databases, Cache, Filestore)

   // register module facades (CustomerVehicle, Indentity, Job)

	// register middleware
	logger := middleware.Logger()

	// register controllers
	controllers.RegisterSysController(mux, controllers.SysDeps{
		Logger: logger,
	})

	return &http.Server{
		Addr:              net.JoinHostPort("", port),
		Handler:           mux,
		ReadHeaderTimeout: 5 * time.Second,
		IdleTimeout:       60 * time.Second,
		MaxHeaderBytes:    1 << 20,
	}, nil
}

func RunServer(ctx context.Context, server *http.Server) error {
	errchan := make(chan error, 1)
	defer close(errchan)

	// listen for termination signals
	stop := make(chan os.Signal, 1)
	signal.Notify(stop, syscall.SIGINT, syscall.SIGTERM, syscall.SIGABRT)

	go func() {
		log.Println("Server listening")
		errchan <- server.ListenAndServe()
	}()

	// Block until
	select {
	case err := <-errchan:
		return err
	case <-stop:
		log.Println("Shutdown signaled")
	case <-ctx.Done():
		log.Println("Context Canceled")
	}

	log.Println("Shutting down server")
	ctx, cancel := context.WithTimeout(
		context.Background(),
		10*time.Second,
	)
	defer cancel()

	if err := server.Shutdown(ctx); err != nil {
		log.Printf("Graceful shutdown failed: %v", err)
		return errors.Join(err, server.Close())
	}

	log.Println("Server stopped")
	return nil
}
