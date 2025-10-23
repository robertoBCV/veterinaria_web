<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Dueño</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" value="<?= htmlspecialchars($owner['name']) ?>" required>
    <label>Teléfono</label><input name="phone" value="<?= htmlspecialchars($owner['phone']) ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($owner['email']) ?>">
    <label>Dirección</label><input name="address" value="<?= htmlspecialchars($owner['address']) ?>">
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
