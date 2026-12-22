package main

import (
	"context"
	"log/slog"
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
		slog.Error("cannot create server", "err", err)
	}

	ctx := context.Background()
	if err := app.RunServer(ctx, server); err != nil {
		slog.Error("server error", "err", err)
	}
}
