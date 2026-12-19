package main

import (
	"context"
	"errors"
	"log"
	"net/http"
	"os"
	"os/signal"
	"syscall"
	"time"
	"vwork/web/server"
)

func main() {
	// healthcheck branch
	if len(os.Args) > 1 && os.Args[1] == "healthcheck" {
		os.Exit(healthcheck())
	}

	s, err := server.NewServer()
	if err != nil {
		log.Fatal(err)
	}

	// listen for termination signals
	stop := make(chan os.Signal, 1)
	signal.Notify(stop, syscall.SIGINT, syscall.SIGTERM, syscall.SIGABRT)

	go func() {
		log.Println("Server listening")
		if err := s.ListenAndServe(); err != nil && !errors.Is(err, http.ErrServerClosed) {
			log.Fatalf("HTTP server error: %v", err)
		}
	}()

	// Block until termination signal
	<-stop
	log.Println("Shutting down server")

	ctx, cancel := context.WithTimeout(
		context.Background(),
		10*time.Second,
	)
	defer cancel()

	if err := s.Shutdown(ctx); err != nil {
		log.Printf("Graceful shutdown failed: %v", err)
	}

	log.Println("Server stopped")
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
