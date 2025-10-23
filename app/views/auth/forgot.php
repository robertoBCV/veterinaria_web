<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card auth-card">
  <h1>Recuperar Contraseña</h1>
  <?php if(!empty($message)): ?><div class="success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if(!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" action="<?= Config::BASE_URL ?>auth/forgot">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Ingresa tu email</label>
    <input type="email" name="email" required>
    <button type="submit">Enviar enlace</button>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
