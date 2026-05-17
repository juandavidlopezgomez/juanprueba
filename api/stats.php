<?php
// === Info del servidor PHP + métricas básicas ===
require_once __DIR__ . '/db.php';

$pdo = get_db();
$count = (int) $pdo->query('SELECT COUNT(*) FROM tasks')->fetchColumn();
$done  = (int) $pdo->query('SELECT COUNT(*) FROM tasks WHERE done = 1')->fetchColumn();

json_response([
  'server' => [
    'php_version'    => phpversion(),
    'sapi'           => php_sapi_name(),
    'sqlite_version' => $pdo->query('SELECT sqlite_version()')->fetchColumn(),
    'time'           => date('c'),
  ],
  'database' => [
    'engine'       => 'sqlite',
    'total_tasks'  => $count,
    'tasks_done'   => $done,
    'tasks_open'   => $count - $done,
    'completion'   => $count > 0 ? round($done / $count * 100, 1) . '%' : '0%',
  ],
  'meta' => [
    'project' => 'juanprueba',
    'runner'  => '404.dev',
    'note'    => 'Servido 100% en navegador via WordPress Playground (PHP-wasm)',
  ],
]);
