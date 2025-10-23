<?php require __DIR__ . '/../_layout_header.php'; ?>
<h1>Panel de Administración</h1>
<div class="grid four">
  <div class="stat">Dueños <span><?= $stats['owners'] ?></span></div>
  <div class="stat">Mascotas <span><?= $stats['pets'] ?></span></div>
  <div class="stat">Citas <span><?= $stats['appointments'] ?></span></div>
  <div class="stat">Usuarios <span><?= $stats['users'] ?></span></div>
</div>
<div class="card">
  <h2>Mantenimiento</h2>
  <p>Puedes cambiar imágenes del sitio, textos y configurar servicios editando la base de datos (tabla <code>services</code>) o ampliando este panel.</p>
  <nav class="chips">
    <a class="chip" href="<?= Config::BASE_URL ?>owners/index">Dueños</a>
    <a class="chip" href="<?= Config::BASE_URL ?>pets/index">Mascotas</a>
    <a class="chip" href="<?= Config::BASE_URL ?>appointments/index">Citas</a>
  </nav>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
