<?php
require_once 'config.php';
require_admin_login();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Panel Administrador</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header style="padding:20px; text-align:center;">
    <h1>Panel de Administrador</h1>
    <p>Hola, <?= htmlspecialchars($_SESSION['admin_username']) ?></p>
    <nav>
      <a href="logout.php">Cerrar sesión</a>
    </nav>
  </header>

  <main class="box">
    <h3>Acciones rápidas</h3>
    <ul>
      <li>Ver/Editar usuarios</li>
      <li>Ver pedidos</li>
      <li>Administrar productos</li>
    </ul>

    <p>Este es el panel base. ¿Quieres que agregue una página para <strong>ver la lista de usuarios</strong> o <strong>gestionar productos</strong> desde aquí?</p>
  </main>
</body>
</html>
