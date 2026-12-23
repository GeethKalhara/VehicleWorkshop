//go:build !dev

package views

import "io/fs"

type staticStore struct{ m manifest }

// LoadManifest must be called once, before the server starts.
func LoadManifest(dir fs.FS) (err error) {
	static.m, err = readManifest(dir)
	return err
}

func (static *staticStore) manifest() (manifest, error) {
	return static.m, nil
}
