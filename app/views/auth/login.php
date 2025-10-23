<?php require __DIR__ . '/../_layout_header.php'; ?>
<div class="card auth-card">
  <img src="<?= Config::BASE_URL ?>assets/logo.png" alt="logo" class="logo">
  <h1>Iniciar Sesión</h1>
  <?php if(!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" action="<?= Config::BASE_URL ?>auth/login">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>Usuario (Email)</label>
    <input type="email" name="email" required>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit">Entrar</button>
    <div class="links">
      <a href="<?= Config::BASE_URL ?>auth/forgot">¿Olvidaste tu contraseña?</a>
      <a href="<?= Config::BASE_URL ?>auth/register">Crear cuenta</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../_layout_footer.php'; ?>
