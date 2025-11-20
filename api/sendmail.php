<?php
header('Content-Type: application/json');
error_reporting(E_ERROR);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['errno' => 1, 'error' => 'Método no permitido']);
    exit;
}

if (!isset($_POST['send']) || $_POST['send'] !== 'mail') {
    echo json_encode(['errno' => 1, 'error' => 'Parámetro send requerido']);
    exit;
}

$destinatario = $_POST['destinatario'] ?? '';
$motivo = $_POST['motivo'] ?? '';
$contenido = $_POST['contenido'] ?? '';

if (empty($destinatario) || empty($motivo) || empty($contenido)) {
    echo json_encode(['errno' => 1, 'error' => 'Faltan datos requeridos']);
    exit;
}

if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['errno' => 1, 'error' => 'Email inválido']);
    exit;
}

// Usar MailSender existente
try {
    require_once '../librarys/MailSender.php';
    $mailSender = new MailSender();
    $result = $mailSender->send($destinatario, $motivo, $contenido);
    echo json_encode($result);
} catch (Exception $e) {
    echo json_encode(['errno' => 1, 'error' => 'Error: ' . $e->getMessage()]);
}
?>