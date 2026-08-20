<?php
session_start();
require 'conexao.php';
header('Content-Type: application/json; charset=utf-8');

$input = json_decode(file_get_contents('php://input'), true);
$hashEnviado = trim($input['nfc_hash'] ?? '');
$usuarioId = $_SESSION['temp_usuario_id'] ?? null;

if (!$usuarioId || $hashEnviado === '') {
    echo json_encode(['sucesso' => false, 'erro' => 'Sessão ou leitura NFC inválida.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, email, nfc_hash FROM usuarios WHERE id = ? LIMIT 1');
$stmt->execute([$usuarioId]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && trim((string)$usuario['nfc_hash']) === $hashEnviado) {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_email'] = $usuario['email'];
    unset($_SESSION['temp_usuario_id']);

    echo json_encode(['sucesso' => true]);
    exit;
}

echo json_encode(['sucesso' => false, 'erro' => 'A tag NFC não corresponde ao usuário autenticado.']);
