<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Nuevo Dueño</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Nombre</label><input name="name" required>
    <label>Teléfono</label><input name="phone" required>
    <label>Email</label><input type="email" name="email">
    <label>Dirección</label><input name="address">
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
