<?php
// config.php
session_start();

// Datos de conexión (ajusta si cambias tu base de datos)
$db_host = 'localhost';
$db_name = 'mi_app';
$db_user = 'root';
$db_pass = '';

// Configuración PDO
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    exit('Error al conectar con la base de datos.');
}

// Funciones de sesión para usuarios normales
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Funciones de sesión para administradores
function is_admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: admin_login.php');
        exit;
    }
}
?>
