<?php
// === API CRUD de tareas ===
// GET    /api/tasks.php             → lista todas
// POST   /api/tasks.php             → crea (body: {text: "..."})
// POST   /api/tasks.php?toggle=N    → marca/desmarca completa
// DELETE /api/tasks.php?id=N        → borra

require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$pdo    = get_db();

try {
  if ($method === 'GET') {
    $rows = $pdo->query('SELECT id, text, done, created_at FROM tasks ORDER BY id DESC')->fetchAll();
    // SQLite devuelve done como 0/1 entero, lo casteamos a bool real
    foreach ($rows as &$r) $r['done'] = (bool) $r['done'];
    json_response($rows);
  }

  if ($method === 'POST' && isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $pdo->prepare('UPDATE tasks SET done = 1 - done WHERE id = ?')->execute([$id]);
    json_response(['ok' => true, 'toggled' => $id]);
  }

  if ($method === 'POST') {
    $body = read_json_body();
    $text = trim($body['text'] ?? '');
    if ($text === '') json_response(['error' => 'text is required'], 400);

    $stmt = $pdo->prepare('INSERT INTO tasks (text) VALUES (?)');
    $stmt->execute([$text]);
    json_response(['ok' => true, 'id' => (int) $pdo->lastInsertId()], 201);
  }

  if ($method === 'DELETE') {
    $id = (int) ($_GET['id'] ?? 0);
    if (!$id) json_response(['error' => 'id is required'], 400);
    $pdo->prepare('DELETE FROM tasks WHERE id = ?')->execute([$id]);
    json_response(['ok' => true, 'deleted' => $id]);
  }

  json_response(['error' => "Method $method not supported"], 405);
} catch (Exception $e) {
  json_response(['error' => $e->getMessage()], 500);
}
