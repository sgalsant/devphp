<?php
require __DIR__ . '/../db.php';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass = $_POST['password'] ?? '';
if ($name === '' || $email === '' || $pass === '') {
    http_response_code(422);
    echo "<p class='error'>Faltan datos</p><p><a href='/users/create.php'>Volver</a></p>";
    exit;
}
$hash = hash('sha256', $pass);
$stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash) VALUES (:n,:e,:p)");
try {
    $stmt->execute([':n' => $name, ':e' => $email, ':p' => $hash]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        echo "<p class='error'>Email duplicado</p><p><a href='/users/create.php'>Volver</a></p>";
        exit;
    }
    throw $e;
}
header('Location: /users/');
