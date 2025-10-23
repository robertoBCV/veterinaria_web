<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Citas</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>appointments/create">Nueva</a>
  <table>
    <thead><tr><th>ID</th><th>Dueño</th><th>Mascota</th><th>Servicio</th><th>Fecha/Hora</th><th>Estado</th><th></th></tr></thead>
    <tbody>
      <?php foreach($appointments as $a): ?>
        <tr>
          <td><?= $a['id'] ?></td><td><?= htmlspecialchars($a['owner_name']) ?></td>
          <td><?= htmlspecialchars($a['pet_name']) ?></td><td><?= htmlspecialchars($a['service_name']) ?></td>
          <td><?= htmlspecialchars($a['date_time']) ?></td><td><?= htmlspecialchars($a['status']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>appointments/edit/<?= $a['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>appointments/delete/<?= $a['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
