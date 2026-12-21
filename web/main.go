package main

import (
	"context"
	"log"
	"os"
	"vwork/web/app"
)

func main() {
	port := os.Getenv("PORT")
	if port == "" {
		port = "80"
	}

	if len(os.Args) > 1 && os.Args[1] == "healthcheck" {
		os.Exit(app.Healthcheck(port))
	}

	server, err := app.CreateServer(port)
	if err != nil {
		log.Fatalf("Cannot create server: %v", err)
	}

	ctx := context.Background()
	if err := app.RunServer(ctx, server); err != nil {
		log.Fatalf("Server error: %v", err)
	}
}
