<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Editar Cita</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Dueño</label>
    <select name="owner_id" required>
      <?php foreach($owners as $o): ?>
        <option value="<?= $o['id'] ?>" <?= $o['id']==$appointment['owner_id']?'selected':'' ?>><?= htmlspecialchars($o['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Mascota</label>
    <select name="pet_id" required>
      <?php foreach($pets as $p): ?>
        <option value="<?= $p['id'] ?>" <?= $p['id']==$appointment['pet_id']?'selected':'' ?>><?= htmlspecialchars($p['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Servicio</label>
    <select name="service_id" required>
      <?php foreach($services as $s): ?>
        <option value="<?= $s['id'] ?>" <?= $s['id']==$appointment['service_id']?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Fecha y hora</label><input type="datetime-local" name="date_time" value="<?= date('Y-m-d\TH:i', strtotime($appointment['date_time'])) ?>" required>
    <label>Notas</label><textarea name="notes"><?= htmlspecialchars($appointment['notes']) ?></textarea>
    <label>Estado</label>
    <select name="status">
      <option value="scheduled" <?= $appointment['status']=='scheduled'?'selected':'' ?>>Programada</option>
      <option value="completed" <?= $appointment['status']=='completed'?'selected':'' ?>>Completada</option>
      <option value="cancelled" <?= $appointment['status']=='cancelled'?'selected':'' ?>>Cancelada</option>
    </select>
    <button type="submit">Actualizar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
