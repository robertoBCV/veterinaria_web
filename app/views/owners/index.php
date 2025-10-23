<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Dueños</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>owners/create">Nuevo</a>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Email</th><th>Dirección</th><th></th></tr></thead>
    <tbody>
      <?php foreach($owners as $o): ?>
        <tr>
          <td><?= $o['id'] ?></td><td><?= htmlspecialchars($o['name']) ?></td><td><?= htmlspecialchars($o['phone']) ?></td>
          <td><?= htmlspecialchars($o['email']) ?></td><td><?= htmlspecialchars($o['address']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>owners/edit/<?= $o['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>owners/delete/<?= $o['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
