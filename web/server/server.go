package server

import (
	"log"
	"net/http"
	"time"
	"vwork/web/views"
)

func CreateServer() (*http.Server, error) {
   mux := http.NewServeMux()

   mux.HandleFunc("GET /health", func(w http.ResponseWriter, r *http.Request) {
      component := views.Health(r.URL.Host)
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
