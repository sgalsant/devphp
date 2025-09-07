<?php
$dsn = 'mysql:host=db;dbname=appdb;charset=utf8mb4';
$user = 'appuser';
$pass = 'secret';
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];
try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Throwable $e) {
  http_response_code(500);
  echo "<h1>Error DB</h1><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
  exit;
}
