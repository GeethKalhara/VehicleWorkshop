package cache

import "context"

type Cache interface {
   Get(ctx context.Context, key string) (any, error)
   Set(ctx context.Context, key string, val any, ttl int) error
   Has(ctx context.Context, key string) (bool, error)
   Del(ctx context.Context, key string) error
   Clear(ctx context.Context) error
}
