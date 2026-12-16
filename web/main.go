package main

import (
	"log"
	"net/http"
	"os"
	"time"
	"vwork/web/server"
)

func main() {
	if len(os.Args) > 1 && os.Args[1] == "healthcheck" {
		os.Exit(healthcheck())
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
