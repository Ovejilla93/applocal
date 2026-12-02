<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre   = trim((string)($_POST['nombre'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$telefono = trim((string)($_POST['telefono'] ?? ''));

if ($nombre === '' || mb_strlen($nombre) > 100) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Nombre inválido o demasiado largo.'];
    header('Location: index.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Correo electrónico inválido.'];
    header('Location: index.php');
    exit;
}

if ($telefono === '' || mb_strlen($telefono) > 20 || !preg_match('/^[0-9+\-\s()]{5,20}$/', $telefono)) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Teléfono inválido (usa entre 5 y 20 dígitos/caracteres válidos).'];
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, telefono) VALUES (:nombre, :email, :telefono)');
    $stmt->execute([
        ':nombre'   => $nombre,
        ':email'    => $email,
        ':telefono' => $telefono,
    ]);

    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Usuario registrado correctamente.'];
} catch (PDOException $e) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Error al guardar en la base de datos.'];
}

header('Location: index.php');
exit;
