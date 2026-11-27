import { defineConfig } from 'vitest/config';
import type { Plugin } from 'vite';
import react from '@vitejs/plugin-react';
import { ViteImageOptimizer } from 'vite-plugin-image-optimizer';
import { compression } from 'vite-plugin-compression2';
import { mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const OUT_DIR = 'theme/assets/dist';
const DEV_PORT = 5173;

/**
 * В dev-режимі пише файл `.hot` з адресою dev-сервера.
 * PHP бачить цей файл і підключає скрипти напряму з Vite (HMR).
 */
function wordpressHotFile(): Plugin {
  const hotFile = resolve(OUT_DIR, '.hot');
  const clean = () => rmSync(hotFile, { force: true });
  return {
    name: 'domowy:hot-file',
    apply: 'serve',
    configureServer(server) {
      server.httpServer?.once('listening', () => {
        mkdirSync(resolve(OUT_DIR), { recursive: true });
        writeFileSync(hotFile, `http://localhost:${DEV_PORT}`);
      });
      ['exit', 'SIGINT', 'SIGTERM'].forEach((sig) =>
        process.on(sig, () => {
          clean();
          if (sig !== 'exit') process.exit();
        }),
      );
    },
  };
}

export default defineConfig({
  base: './',
  plugins: [
    react(),
    wordpressHotFile(),
    ViteImageOptimizer({
      png: { quality: 80 },
      jpeg: { quality: 78 },
      jpg: { quality: 78 },
      webp: { quality: 80 },
      avif: { quality: 60 },
    }),
    compression({ algorithms: ['gzip', 'brotliCompress'], threshold: 1024 }),
  ],
  server: {
    port: DEV_PORT,
    strictPort: true,
    cors: true,
    origin: `http://localhost:${DEV_PORT}`,
  },
  build: {
    outDir: OUT_DIR,
    emptyOutDir: true,
    manifest: true,
    target: 'es2020',
    minify: 'terser',
    terserOptions: {
      compress: { drop_console: true, passes: 2 },
      format: { comments: false },
    },
    cssMinify: false, // CSS мініфікує cssnano у PostCSS
    sourcemap: false,
    assetsInlineLimit: 4096,
    rollupOptions: {
      input: 'src/main.tsx',
    },
  },
  test: {
    globals: true,
    environment: 'jsdom',
    setupFiles: ['src/test/setup.ts'],
    css: false,
  },
});
