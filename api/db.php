<?php
// === Conexión compartida a SQLite ===
// Usamos SQLite para que funcione tanto en hosting tradicional como en
// WordPress Playground (que no tiene MySQL).

function get_db(): PDO {
  $dbPath = __DIR__ . '/../database/juanprueba.db';
  $needsInit = !file_exists($dbPath);

  $pdo = new PDO('sqlite:' . $dbPath);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

  if ($needsInit) {
    // Carga el schema + data inicial desde el seed
    $seed = file_get_contents(__DIR__ . '/../database/seed.sql');
    if ($seed) $pdo->exec($seed);
  }

  return $pdo;
}

function json_response($data, int $status = 200): void {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  header('Access-Control-Allow-Origin: *');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  exit;
}

function read_json_body(): array {
  $raw = file_get_contents('php://input');
  $parsed = json_decode($raw, true);
  return is_array($parsed) ? $parsed : [];
}
