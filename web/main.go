package main

import (
	"context"
	"log"
	"net/http"
	"os"
	"os/signal"
	"syscall"
	"time"
	"vwork/web/app"
	"vwork/web/app/controllers"
	"vwork/web/app/middleware"
)

func main() {
	// healthcheck branch
	if len(os.Args) > 1 && os.Args[1] == "healthcheck" {
		os.Exit(healthcheck())
	}

   app, err := createserver()
   if err != nil {
      log.Fatalf("Cannot create server: %v", err)
   }

	ctx := context.Background()
	if err := runserver(ctx, app); err != nil {
		log.Fatalf("Server error: %v", err)
	}
}

func createserver() (*app.App, error) {
	mux := http.NewServeMux()

   // register middleware
	logger := middleware.Logger()

	// register controllers
	controllers.RegisterSysController(mux, controllers.SysDeps{
		Logger: logger,
	})

	ls, err := app.NewListeners(mux)
	if err != nil {
		return nil, err
	}

	return &app.App{Listeners: ls}, nil
}

func runserver(ctx context.Context, app *app.App) error {
	errchan := make(chan error, 1)

	// listen for termination signals
	stop := make(chan os.Signal, 1)
	signal.Notify(stop, syscall.SIGINT, syscall.SIGTERM, syscall.SIGABRT)

	go func() {
		log.Println("Server listening")
		errchan <- app.ListenAndServe()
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

	if err := app.Shutdown(ctx); err != nil {
		log.Printf("Graceful shutdown failed: %v", err)
		return err
	}

	log.Println("Server stopped")
	return nil
}

func healthcheck() int {
	client := http.Client{
		Timeout: 2 * time.Second,
	}

	res, err := client.Get("http://127.0.0.1/health")
	if err != nil {
		return 1
	}
	defer res.Body.Close()

	if res.StatusCode != http.StatusOK {
		return 1
	}
	return 0
}
