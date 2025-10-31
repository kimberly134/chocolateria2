<?php
require_once 'config.php';
require_login();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inicio</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
    <nav>
      <a href="logout.php">Cerrar sesión</a>
    </nav>
  </header>
  <main class="box">
    <p>Esta es la página protegida. Aquí puedes poner tu contenido web.</p>
  </main>
</body>
</html>
