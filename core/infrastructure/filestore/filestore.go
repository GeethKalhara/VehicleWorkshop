package filestore

import (
	"context"
	"io"
)

type FileMeta struct {
	Size        int64
	ContentType string
	Filename    string
}

type Filestore interface {
	Save(ctx context.Context, key string, content io.Reader) error
	Read(ctx context.Context, key string) (io.ReadCloser, error)
	Meta(ctx context.Context, key string) (FileMeta, error)
	Has(ctx context.Context, key string) (bool, error)
	Del(ctx context.Context, key string) error
}
