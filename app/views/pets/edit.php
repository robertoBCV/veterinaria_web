<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Mascota</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Dueño</label>
    <select name="owner_id" required>
      <?php foreach($owners as $o): ?>
        <option value="<?= $o['id'] ?>" <?= $o['id']==$pet['owner_id']?'selected':'' ?>><?= htmlspecialchars($o['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Nombre</label><input name="name" value="<?= htmlspecialchars($pet['name']) ?>" required>
    <label>Especie</label><input name="species" value="<?= htmlspecialchars($pet['species']) ?>" required>
    <label>Raza</label><input name="breed" value="<?= htmlspecialchars($pet['breed']) ?>">
    <label>Sexo</label><select name="sex"><option <?= $pet['sex']=='M'?'selected':'' ?>>M</option><option <?= $pet['sex']=='F'?'selected':'' ?>>F</option></select>
    <label>Nacimiento</label><input type="date" name="birthdate" value="<?= htmlspecialchars($pet['birthdate']) ?>">
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
