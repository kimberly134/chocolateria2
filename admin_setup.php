<?php
// admin_setup.php
require_once 'config.php';

// Crea la tabla admins si no existe
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

$pdo->exec($sql);

// Lista de administradores a crear (usuario => contraseña plana)
$admins = [
    "Kimberly Naomi" => "Kimberly123",
    "Maria del Pilar" => "Maria123",
    "Jorge Mario" => "Jorge123",
    "Ximena Torres" => "Ximena123",
];

$inserted = [];
$skipped = [];

$checkStmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? LIMIT 1");
$insertStmt = $pdo->prepare("INSERT INTO admins (username, password_hash, full_name) VALUES (?, ?, ?)");

foreach ($admins as $username => $plainPass) {
    $checkStmt->execute([$username]);
    if ($checkStmt->fetch()) {
        $skipped[] = $username;
        continue;
    }
    $hash = password_hash($plainPass, PASSWORD_DEFAULT);
    $insertStmt->execute([$username, $hash, $username]);
    $inserted[] = $username;
}

?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Setup Administradores</title>
</head>
<body style="font-family:Arial, sans-serif; padding:20px;">
<h2>Setup de administradores</h2>
<?php if (!empty($inserted)): ?>
    <p>Se agregaron los siguientes administradores:</p>
    <ul>
    <?php foreach ($inserted as $u): ?><li><?=htmlspecialchars($u)?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (!empty($skipped)): ?>
    <p>Ya existían (se omitieron):</p>
    <ul>
    <?php foreach ($skipped as $u): ?><li><?=htmlspecialchars($u)?></li><?php endforeach; ?>
    </ul>
<?php endif; ?>

<p>Ahora ve a <a href="admin_login.php">admin_login.php</a> para entrar al panel de administradores.</p>
<p>Por seguridad, elimina o protege este archivo después de usarlo.</p>
</body>
</html>
