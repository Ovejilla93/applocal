<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id       = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nombre   = trim((string)($_POST['nombre'] ?? ''));
$email    = trim((string)($_POST['email'] ?? ''));
$telefono = trim((string)($_POST['telefono'] ?? ''));

if (!$id || $id <= 0) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'ID de usuario inválido.'];
    header('Location: index.php');
    exit;
}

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
    $stmt = $pdo->prepare(
        'UPDATE usuarios SET nombre = :nombre, email = :email, telefono = :telefono WHERE id = :id'
    );
    $stmt->execute([
        ':nombre'   => $nombre,
        ':email'    => $email,
        ':telefono' => $telefono,
        ':id'       => $id,
    ]);

    $exists = $pdo->prepare('SELECT 1 FROM usuarios WHERE id = :id');
    $exists->execute([':id' => $id]);

    if (!$exists->fetchColumn()) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'El usuario no existe.'];
    } else {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Usuario actualizado correctamente.'];
    }
} catch (PDOException $e) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Error al actualizar en la base de datos.'];
}

header('Location: index.php');
exit;
