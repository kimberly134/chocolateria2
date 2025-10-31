<?php
require_once 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Completa usuario y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header('Location: index.html');
            exit;
        } else {
            $errors[] = 'Usuario o contraseña incorrectos.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Iniciar sesión</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="box">
    <h1>Iniciar sesión</h1>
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
      <label>Usuario<br>
        <input name="username" required value="<?= htmlspecialchars($username ?? '') ?>">
      </label>
      <label>Contraseña<br>
        <input type="password" name="password" required>
      </label>
      <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
    <hr style="margin: 20px 0;">

<div class="admin-access">
  <p>¿Eres administrador?</p>
  <a href="admin_login.php" class="admin-btn">Acceder al panel</a>
</div>

  </main>
</body>
</html>
