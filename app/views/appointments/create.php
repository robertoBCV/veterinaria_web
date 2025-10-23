<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Nueva Cita</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Dueño</label>
    <select name="owner_id" required>
      <?php foreach($owners as $o): ?><option value="<?= $o['id'] ?>"><?= htmlspecialchars($o['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Mascota</label>
    <select name="pet_id" required>
      <?php foreach($pets as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Servicio</label>
    <select name="service_id" required>
      <?php foreach($services as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?>
    </select>
    <label>Fecha y hora</label><input type="datetime-local" name="date_time" required>
    <label>Notas</label><textarea name="notes"></textarea>
    <label>Estado</label>
    <select name="status">
      <option value="scheduled">Programada</option>
      <option value="completed">Completada</option>
      <option value="cancelled">Cancelada</option>
    </select>
    <button type="submit">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
