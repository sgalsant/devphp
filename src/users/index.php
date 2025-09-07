<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../header.php';
$users = $pdo->query("SELECT id,name,email,created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<h1>Usuarios</h1>
<p class="actions"><a class="btn btn-primary" href="/users/create.php">➕ Nuevo usuario</a></p>
<div class="card">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Creado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><a href="/users/show.php?id=<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?></a></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['created_at']) ?></td>
          <td class="actions">
            <a class="btn" href="/users/edit.php?id=<?= (int)$u['id'] ?>">✏️ Editar</a>
            <form action="/users/destroy.php" method="post" style="display:inline" onsubmit="return confirm('¿Eliminar este usuario?');">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button class="btn btn-danger" type="submit">🗑️ Eliminar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../footer.php'; ?>