<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure NFC | Painel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="panel-page">
    <a href="index.php" class="back-button">← <span>Voltar</span></a>

    <main class="panel-card">
        <div class="success-icon">✓</div>
        <span class="eyebrow">ACESSO AUTORIZADO</span>
        <h1>Bem-vindo!</h1>
        <p>Sua identidade foi confirmada com sucesso através da autenticação de dois fatores.</p>

        <div class="user-box">
            <span>Usuário autenticado</span>
            <strong><?= htmlspecialchars($_SESSION['usuario_email'] ?? 'Usuário') ?></strong>
        </div>

        <a href="logout.php" class="logout-button">Sair da conta</a>
    </main>
</body>
</html>
