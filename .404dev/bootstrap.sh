#!/bin/bash
# === Setup pre-arranque para juanprueba ===
# Se ejecuta antes de servir la app en 404.dev / WordPress Playground

set -e

echo "🧪 Preparando juanprueba..."

# Crear directorios si no existen
mkdir -p database

# Si no existe el archivo .env, copiar el example
[ ! -f .env ] && cp .404dev/env.example .env

# Permisos para que SQLite pueda escribir el archivo .db
chmod -R 755 database 2>/dev/null || true

echo "✅ Listo — sirviendo desde index.html"
