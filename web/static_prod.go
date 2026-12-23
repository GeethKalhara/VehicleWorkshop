//go:build !dev

package main

import (
	"embed"
	"io/fs"
)

//go:embed all:dist/static
var embedded embed.FS

func staticFiles() (fs.FS, error) {
   return fs.Sub(embedded, "dist/static")
}
