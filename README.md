# 🧪 juanprueba

[![Open in 404.dev](https://img.shields.io/badge/Open%20in-404.dev-00dc82?style=for-the-badge&logo=php&logoColor=white)](https://404.dev/r/juandavidlopezgomez/juanprueba)

Demo **multi-lenguaje** que corre 100% en el navegador via 404.dev —
sin servidor, sin Docker, sin setup local.

---

## 🌐 Probar en vivo

👉 **Abrilo en 404.dev**: [https://404.dev/r/juandavidlopezgomez/juanprueba](https://404.dev/r/juandavidlopezgomez/juanprueba)

Carga PHP 8.2 + SQLite via WordPress Playground en ~20 segundos la primera vez,
después es instantáneo.

---

## 🛠️ Stack

| Capa | Tech |
|---|---|
| Frontend | HTML + CSS (tema verde profesional) |
| Lógica cliente | JavaScript vanilla con `fetch()` |
| Backend | PHP 8.2 (vanilla, sin frameworks) |
| Base de datos | SQLite (con seed que se autoejecuta) |
| Snippets | Python (quicksort) + Rust (fibonacci) — solo de muestra |

---

## 📂 Estructura

```
juanprueba/
├── .404dev/              ← Config para correr en 404.dev
│   ├── config.json
│   ├── env.example
│   └── bootstrap.sh
├── assets/
│   ├── style.css         ← Tema verde
│   └── app.js            ← Frontend logic
├── api/
│   ├── db.php            ← Conexión SQLite compartida
│   ├── tasks.php         ← CRUD de tareas
│   └── stats.php         ← Info del servidor
├── database/
│   ├── seed.sql          ← Schema + data inicial (SQLite)
│   └── schema-original-mysql.sql  ← Referencia (no se usa)
├── index.html            ← Entry point
└── README.md
```

---

## 🚀 Correr localmente

### Opción A: PHP built-in server (recomendado)

```bash
php -S localhost:8000
```

Abrí http://localhost:8000.

### Opción B: con Docker

```bash
docker run -p 8000:80 -v $PWD:/var/www/html php:8.2-apache
```

### Opción C: en 404.dev (sin instalar nada)

Hacé clic en el badge arriba ⬆

---

## 📡 API Endpoints

| Método | Path | Descripción |
|---|---|---|
| `GET` | `/api/tasks.php` | Lista todas las tareas |
| `POST` | `/api/tasks.php` | Crea una tarea (body JSON: `{"text":"..."}`) |
| `POST` | `/api/tasks.php?toggle=N` | Marca/desmarca la tarea N |
| `DELETE` | `/api/tasks.php?id=N` | Borra la tarea N |
| `GET` | `/api/stats.php` | Info del servidor PHP + métricas de la DB |

Ejemplo:
```bash
curl http://localhost:8000/api/tasks.php
curl -X POST -H "Content-Type: application/json" \
  -d '{"text":"Mi nueva tarea"}' \
  http://localhost:8000/api/tasks.php
```

---

## 🗃️ Base de datos

El proyecto usa SQLite con un seed automático en `database/seed.sql`.
**La primera vez que se accede al sitio**, `api/db.php` crea
`database/juanprueba.db` y ejecuta el schema + data inicial.

Si querés resetear: borrá `database/juanprueba.db` y recargá la página.

### Schema (SQLite)

```sql
tasks (id, text, done, created_at)
users (id, email, name, created_at)
```

El equivalente MySQL original está en `database/schema-original-mysql.sql` solo de referencia.

---

## 💚 Hecho con

- Cero frameworks
- Cero npm packages
- Cero servidor remoto (cuando corre en 404.dev)
- Mucho café ☕

---

## 📄 Licencia

MIT — Hacé lo que quieras con este código.
