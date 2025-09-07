<?php
require __DIR__ . '/../db.php';
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    echo "ID inválido";
    exit;
}
$stmt = $pdo->prepare("DELETE FROM users WHERE id=:id");
$stmt->execute([':id' => $id]);
header('Location: /users/');
