package server

import (
	"fmt"
	"html"
	"log"
	"net/http"
	"time"
	"vwork/web/views"
)

func CreateServer() (*http.Server, error) {
   mux := http.NewServeMux()

   mux.HandleFunc("GET /healthcheck", func(w http.ResponseWriter, r *http.Request) {
      fmt.Fprintf(w, "Hello Sailor (from %q)", html.EscapeString(r.URL.Path))
   })

   mux.HandleFunc("GET /dummy", func(w http.ResponseWriter, r *http.Request) {
      component := views.Hello(r.URL.Host)
      w.Header().Set("Content-Type", "text/html; charset=utf-8")

      if err := component.Render(r.Context(), w); err != nil {
         log.Printf("templ rendering error: %v", err)
         http.Error(w, "Rendering failed", http.StatusInternalServerError)
         return
      }
   })

   server := &http.Server{
      Addr: ":80",
      Handler: mux,
      ReadTimeout: 10 * time.Second,
	   WriteTimeout: 10 * time.Second,
	   MaxHeaderBytes: 1 << 20,
   }
   return server, nil
}

func RunServer(server *http.Server) error {
   if err := server.ListenAndServe(); err != nil {
      return err
   }
   return nil
}
