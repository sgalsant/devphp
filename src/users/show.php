<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();
if (!$user) {
  http_response_code(404);
  echo "<p class='error'>Usuario no encontrado</p>";
  require __DIR__ . '/../footer.php';
  exit;
}
?>
<h1>Detalle de usuario #<?= (int)$user['id'] ?></h1>
<div class="card">
  <p><strong>Nombre:</strong> <?= htmlspecialchars($user['name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
  <p><strong>Creado:</strong> <?= htmlspecialchars($user['created_at']) ?></p>
</div>
<p class="actions"><a class="btn" href="/users/edit.php?id=<?= (int)$user['id'] ?>">✏️ Editar</a><a class="btn" href="/users/">Volver</a></p>
<?php require __DIR__ . '/../footer.php'; ?>