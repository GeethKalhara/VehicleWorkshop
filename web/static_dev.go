//go:build dev

package main

import (
	"io/fs"
	"os"
)

// Relative to web/, where air runs the server.
func staticFiles() (fs.FS, error) {
   return os.DirFS("dist/static"), nil
}
