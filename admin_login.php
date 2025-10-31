<?php
require_once 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Completa usuario y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $username;
            header('Location: index.html');
            exit;
        } else {
            $errors[] = 'Usuario o contraseña de administrador incorrectos.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Panel administrador - Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="box">
    <h1>Acceso Administrador</h1>
    <?php if (!empty($errors)): ?>
      <div class="errors">
        <ul>
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="">
      <label>Usuario (nombre completo)<br>
        <input name="username" required value="<?= htmlspecialchars($username ?? '') ?>">
      </label>
      <label>Contraseña<br>
        <input type="password" name="password" required>
      </label>
      <button type="submit">Entrar como admin</button>
    </form>

    <p><a href="login.php">Volver al inicio de usuario</a></p>
  </main>
</body>
</html>
