package main

import (
	"log"
	"vwork/web/server"
)

func main() {
	if len(os.Args) > 1 && os.Args[1] == "healthcheck" {
		os.Exit(0)
	}

	s, err := server.CreateServer()
	if err != nil {
		log.Fatal(err)
	}

	err = server.RunServer(s)
	if err != nil {
		log.Fatal(err)
	}
}
