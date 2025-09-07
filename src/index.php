<?php
$dsn = 'mysql:host=db;dbname=appdb;charset=utf8mb4';
$user = 'appuser';
$pass = 'secret';
try {
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
  $time = $pdo->query('SELECT NOW() AS t')->fetch()['t'] ?? 'unknown';
} catch (Throwable $e) {
  $time = 'DB not ready: ' . $e->getMessage();
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Inicio</title>
  <style>
    body {
      font-family: system-ui, Segoe UI, Roboto, Arial, sans-serif;
      margin: 40px
    }

    .card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 16px;
      max-width: 720px
    }
  </style>
</head>

<body>
  <h1>¡Funciona! 🐘</h1>
  <div class="card">
    <p>Stack: <strong>Apache → PHP-FPM</strong> + MariaDB + phpMyAdmin.</p>
    <p>Conexión a MariaDB: <code><?= htmlspecialchars($time) ?></code></p>
    <ul>
      <li><a href="/info.php">phpinfo()</a></li>
      <li><a href="/users/">CRUD de usuarios</a></li>
      <li><a href="http://localhost:8081" target="_blank" rel="noopener">phpMyAdmin</a></li>
    </ul>
  </div>
</body>

</html>