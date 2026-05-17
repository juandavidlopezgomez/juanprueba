-- === Schema + data inicial (SQLite compatible) ===
-- Este archivo se ejecuta automáticamente la primera vez que se accede a la app

CREATE TABLE IF NOT EXISTS tasks (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  text        TEXT NOT NULL,
  done        INTEGER NOT NULL DEFAULT 0,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  email       TEXT UNIQUE NOT NULL,
  name        TEXT NOT NULL,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Data de ejemplo (todos los emails son ficticios)
INSERT INTO users (email, name) VALUES
  ('demo@juanprueba.test', 'Demo User'),
  ('juan@juanprueba.test', 'Juan David'),
  ('tester@juanprueba.test', 'Tester QA');

INSERT INTO tasks (text, done) VALUES
  ('Aprender Astro y Next.js', 0),
  ('Subir mi primer repo a 404.dev', 1),
  ('Refactorizar el módulo de auth', 0),
  ('Escribir tests del API', 0),
  ('Hacer deploy en Vercel', 1);
