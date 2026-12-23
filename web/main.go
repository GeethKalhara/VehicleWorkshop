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

   static, e := staticFiles()
   if e != nil {
      slog.Error("cannot read static files", "err", e)
      os.Exit(1)
   }

	server, err := app.CreateServer(port, static)
	if err != nil {
		slog.Error("cannot create server", "err", err)
      os.Exit(1)
	}

	ctx := context.Background()
	if err := app.RunServer(ctx, server); err != nil {
		slog.Error("server error", "err", err)
      os.Exit(1)
	}
}
