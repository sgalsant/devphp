<?php require __DIR__ . '/../header.php'; ?>
<h1>Nuevo usuario</h1>
<div class="card">
  <form method="post" action="/users/store.php">
    <div class="actions" style="gap:12px;flex-wrap:wrap">
      <div style="flex:1 1 280px"><label>Nombre</label><input type="text" name="name" required></div>
      <div style="flex:1 1 280px"><label>Email</label><input type="email" name="email" required></div>
      <div style="flex:1 1 280px"><label>Contraseña</label><input type="password" name="password" minlength="6" required></div>
    </div>
    <p class="actions"><button class="btn btn-primary" type="submit">Guardar</button><a class="btn" href="/users/">Cancelar</a></p>
  </form>
</div><?php require __DIR__ . '/../footer.php'; ?>