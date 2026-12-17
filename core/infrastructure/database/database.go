package database

import "context"

type QueryFunc func(query string, params map[string]any) ([]map[string]any, error)

type Database interface {
   Execute(ctx context.Context, query func(query QueryFunc) error) error
   Query(ctx context.Context, sql string, params map[string]any) ([]map[string]any, error)
}
