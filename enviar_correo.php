<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Faltan dependencias de Composer (vendor/autoload.php). Ejecuta composer install en el servidor.'
    ]);
    exit;
}
require_once $autoloadPath;
require_once __DIR__ . '/conexion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID de usuario inválido.']);
    exit;
}

$stmt = $pdo->prepare('SELECT nombre, email, telefono FROM usuarios WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Usuario no encontrado.']);
    exit;
}

$smtpHost = getenv('SMTP_HOST') ?: '';
$smtpUser = getenv('SMTP_USER') ?: '';
$smtpPassword = getenv('SMTP_PASSWORD') ?: '';
$smtpPort = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT);
$smtpEncryption = strtolower(getenv('SMTP_ENCRYPTION') ?: 'tls');
$fromEmail = getenv('SMTP_FROM') ?: $smtpUser;
$fromName = getenv('SMTP_FROM_NAME') ?: 'AppLocal';
$adminEmail = getenv('SMTP_ADMIN_EMAIL') ?: '';

if (
    $smtpHost === '' || $smtpUser === '' || $smtpPassword === '' ||
    !$smtpPort || $smtpPort < 1 || $smtpPort > 65535 ||
    !in_array($smtpEncryption, ['tls', 'ssl'], true) ||
    !filter_var($fromEmail, FILTER_VALIDATE_EMAIL) ||
    ($adminEmail !== '' && !filter_var($adminEmail, FILTER_VALIDATE_EMAIL))
) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'El correo no está configurado. Define SMTP_HOST, SMTP_USER, SMTP_PASSWORD y SMTP_FROM en el entorno.'
    ]);
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPassword;
    $mail->SMTPSecure = $smtpEncryption === 'ssl'
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $smtpPort;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($usuario['email'], $usuario['nombre']);

    if ($adminEmail !== '') {
        $mail->addCC($adminEmail);
    }

    $nombreEsc   = htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8');
    $emailEsc    = htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8');
    $telefonoEsc = htmlspecialchars($usuario['telefono'], ENT_QUOTES, 'UTF-8');

    $mail->isHTML(true);
    $mail->Subject = 'Confirmación de Registro - AppLocal';
    $mail->Body    = "
        <h2>Datos de Registro en AppLocal</h2>
        <p>Se ha enviado la notificación con la información registrada:</p>
        <ul>
            <li><strong>Nombre:</strong> {$nombreEsc}</li>
            <li><strong>Email:</strong> {$emailEsc}</li>
            <li><strong>Teléfono:</strong> {$telefonoEsc}</li>
        </ul>
    ";
    $mail->AltBody = "Datos de Registro en AppLocal\n"
                   . "Nombre: {$usuario['nombre']}\n"
                   . "Email: {$usuario['email']}\n"
                   . "Teléfono: {$usuario['telefono']}\n";

    $mail->send();
    echo json_encode([
        'success' => true,
        'message' => 'Correo enviado correctamente a ' . $usuario['email']
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al enviar correo: ' . $mail->ErrorInfo
    ]);
}
