package app

import (
	"net/http"
	"time"
)

func Healthcheck(port string) int {
	client := http.Client{
		Timeout: 2 * time.Second,
	}
	defer client.CloseIdleConnections()

	res, err := client.Get("http://127.0.0.1:" + port + "/health")
	if err != nil {
		return 1
	}
	defer func() { _ = res.Body.Close() }()

	if res.StatusCode != http.StatusOK {
		return 1
	}
	return 0
}
