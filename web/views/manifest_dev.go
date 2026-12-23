//go:build dev

package views

import (
	"io/fs"
	"sync"
	"time"
)

// staticStore re-reads the manifest whenever Bun has rewritten it.
type staticStore struct {
	dir   fs.FS
	mutex sync.Mutex
	mod   time.Time
	m     manifest
}

func LoadManifest(dir fs.FS) error {
	static.dir = dir
	return nil
}

func (static *staticStore) manifest() (manifest, error) {
	static.mutex.Lock()
	defer static.mutex.Unlock()

	info, err := fs.Stat(static.dir, MANIFEST_FILE)
	if err != nil {
		return nil, err
	}

	if !info.ModTime().Equal(static.mod) {
		m, err := readManifest(static.dir)
		if err != nil {
			return nil, err
		}
		static.m = m
		static.mod = info.ModTime()
	}
	return static.m, nil
}
