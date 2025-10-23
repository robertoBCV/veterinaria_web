<?php require __DIR__ . '/../_layout_header.php'; ?>
<section class="grid two">
  <div class="card">
    <h1>Reserva de Citas</h1>
    <p>Reserva una cita para tu mascota. Te confirmaremos por correo o WhatsApp.</p>
    <form method="post" action="<?= Config::BASE_URL ?>home/index" id="quick-book">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <h3>Datos del dueño</h3>
      <label>Nombre</label><input name="owner_name" required>
      <label>Teléfono</label><input name="owner_phone" required>
      <label>Email</label><input type="email" name="owner_email" required>
      <label>Dirección</label><input name="owner_address">
      <h3>Datos de la mascota</h3>
      <label>Nombre</label><input name="pet_name" required>
      <label>Especie</label><input name="species" placeholder="Perro, Gato..." required>
      <label>Raza</label><input name="breed">
      <label>Sexo</label><select name="sex"><option>M</option><option>F</option></select>
      <label>Fecha de nacimiento</label><input type="date" name="birthdate">
      <h3>Servicio y horario</h3>
      <label>Servicio</label>
      <select name="service_id" required>
        <?php foreach($services as $s): ?>
          <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <label>Fecha y hora</label><input type="datetime-local" name="date_time" required>
      <label>Notas</label><textarea name="notes"></textarea>
      <button type="submit">Reservar</button>
    </form>
  </div>
  <div class="card">
    <h2>Servicios</h2>
    <ul>
      <?php foreach($services as $s): ?><li><strong><?= htmlspecialchars($s['name']) ?></strong> — <?= htmlspecialchars($s['description']) ?></li><?php endforeach; ?>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
