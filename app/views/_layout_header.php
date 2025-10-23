<?php
$base = Config::BASE_URL;
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Config::APP_NAME ?></title>
<link rel="stylesheet" href="<?= $base ?>assets/css/styles.css">
<script defer src="<?= $base ?>assets/js/app.js"></script>
</head>
<body>
<header class="topbar">
  <div class="container">
    <a class="brand" href="<?= $base ?>">🐾 <?= Config::APP_NAME ?></a>
    <nav>
      <a href="<?= $base ?>">Inicio</a>
      <?php if(!empty($_SESSION['user'])): ?>
        <a href="<?= $base ?>admin/dashboard">Admin</a>
        <span>Hola, <?= htmlspecialchars($_SESSION['user']['name']) ?> (<?= htmlspecialchars($_SESSION['user']['role_name']) ?>)</span>
        <a href="<?= $base ?>auth/logout">Salir</a>
      <?php else: ?>
        <a href="<?= $base ?>auth/login">Ingresar</a>
        <a href="<?= $base ?>auth/register">Registrarse</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php if(!empty($_SESSION['flash'])): ?><div class="flash"><?= $_SESSION['flash']; unset($_SESSION['flash']); ?></div><?php endif; ?>
