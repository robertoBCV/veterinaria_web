<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Nueva Mascota</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Dueño</label>
    <select name="owner_id" required>
      <?php foreach($owners as $o): ?><option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Nombre</label><input name="name" required>
    <label>Especie</label><input name="species" required>
    <label>Raza</label><input name="breed">
    <label>Sexo</label><select name="sex"><option>M</option><option>F</option></select>
    <label>Nacimiento</label><input type="date" name="birthdate">
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
