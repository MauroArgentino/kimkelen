import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'

export default defineConfig({
  // Los assets se sirven desde /spa; Symfony publica el index en /app.
  base: '/spa/',
  plugins: [react(), tailwindcss()],
  build: {
    outDir: '../public/spa',
    emptyOutDir: true,
  },
})
