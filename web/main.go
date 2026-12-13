package main

import (
	"fmt"
	"time"
)

func main() {
	for {
		fmt.Println("Hello Sailor!")
		time.Sleep(2 * time.Second)
	}
}
