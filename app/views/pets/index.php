<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card">
  <h1>Mascotas</h1>
  <a class="btn" href="<?= Config::BASE_URL ?>pets/create">Nuevo</a>
  <table>
    <thead><tr><th>ID</th><th>Nombre</th><th>Dueño</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Nacimiento</th><th></th></tr></thead>
    <tbody>
      <?php foreach($pets as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars($p['owner_name']) ?></td>
          <td><?= htmlspecialchars($p['species']) ?></td><td><?= htmlspecialchars($p['breed']) ?></td>
          <td><?= htmlspecialchars($p['sex']) ?></td><td><?= htmlspecialchars($p['birthdate']) ?></td>
          <td>
            <a href="<?= Config::BASE_URL ?>pets/edit/<?= $p['id'] ?>">Editar</a>
            <a href="<?= Config::BASE_URL ?>pets/delete/<?= $p['id'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
