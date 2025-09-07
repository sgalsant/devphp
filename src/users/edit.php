<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT id,name,email FROM users WHERE id=:id");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();
if (!$user) {
  http_response_code(404);
  echo "<p class='error'>Usuario no encontrado</p>";
  require __DIR__ . '/../footer.php';
  exit;
}
?>
<h1>Editar usuario</h1>
<div class="card">
  <form method="post" action="/users/update.php">
    <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
    <div class="actions" style="gap:12px;flex-wrap:wrap">
      <div style="flex:1 1 280px"><label>Nombre</label><input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></div>
      <div style="flex:1 1 280px"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
      <div style="flex:1 1 280px"><label>Nueva contraseña (opcional)</label><input type="password" name="password" minlength="6" placeholder="Dejar en blanco para no cambiar"></div>
    </div>
    <p class="actions"><button class="btn btn-primary" type="submit">Actualizar</button><a class="btn" href="/users/">Cancelar</a></p>
  </form>
</div><?php require __DIR__ . '/../footer.php'; ?>