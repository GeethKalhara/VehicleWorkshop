package main

import (
	"log"
	"vwork/web/server"
)

func main() {
	s, err := server.CreateServer()
	if err != nil {
		log.Fatal(err)
	}

	err = server.RunServer(s)
	if err != nil {
		log.Fatal(err)
	}
}
