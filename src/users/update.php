<?php
require __DIR__ . '/../db.php';

$id    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password']   ?? '';

if ($id <= 0 || $name === '' || $email === '') {
    http_response_code(422);
    echo "<p class='error'>Datos inválidos</p><p><a href='/users/'>Volver</a></p>";
    exit;
}

try {
    if ($pass !== '') {
        // Para docencia mantenemos SHA-256; en real usa password_hash()
        $hash   = hash('sha256', $pass);
        $sql    = "UPDATE users SET name = :name, email = :email, password_hash = :ph WHERE id = :id";
        $params = [
            ':name'  => $name,
            ':email' => $email,
            ':ph'    => $hash,
            ':id'    => $id
        ];
    } else {
        $sql    = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $params = [
            ':name'  => $name,
            ':email' => $email,
            ':id'    => $id
        ];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    header('Location: /users/show.php?id=' . $id);
    exit;

} catch (PDOException $e) {
    // 23000 = violación de restricción (p. ej. email UNIQUE)
    if ($e->getCode() === '23000') {
        echo "<p class='error'>El email ya existe</p><p><a href='/users/edit.php?id=" . (int)$id . "'>Volver</a></p>";
        exit;
    }
    throw $e;
}
