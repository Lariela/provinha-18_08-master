<?php
session_start();

$loginErro = $_SESSION['login_erro'] ?? '';
$cadastroErro = $_SESSION['cadastro_erro'] ?? '';
$cadastroSucesso = $_SESSION['cadastro_sucesso'] ?? '';
$cadastroEmail = $_SESSION['cadastro_email'] ?? '';

unset(
    $_SESSION['login_erro'],
    $_SESSION['cadastro_erro'],
    $_SESSION['cadastro_sucesso'],
    $_SESSION['cadastro_email']
);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure NFC | Acesso</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="brand-panel">
            <div class="brand-icon">⌁</div>
            <span class="eyebrow">SECURE NFC</span>
            <h1>Seu acesso,<br><strong>mais seguro.</strong></h1>
            <p>Entre com sua senha e confirme sua identidade através da autenticação NFC.</p>
            <div class="security-badge">✓ Autenticação em 2 fatores</div>
        </section>

        <section class="forms-panel">
            <div class="form-box">
                <span class="form-label">ACESSAR CONTA</span>
                <h2>Bem-vindo de volta</h2>
                <p class="form-description">Digite seus dados para continuar.</p>

                <?php if ($loginErro): ?>
                    <div class="message error"><?= htmlspecialchars($loginErro) ?></div>
                <?php endif; ?>

                <form action="auth_process.php" method="POST" autocomplete="on">
                    <input type="hidden" name="acao" value="login">

                    <label for="login-email">E-mail</label>
                    <input id="login-email" type="email" name="email" placeholder="voce@email.com" required autocomplete="email">

                    <label for="login-senha">Senha</label>
                    <input id="login-senha" type="password" name="senha" placeholder="Digite sua senha" required autocomplete="current-password">

                    <button class="primary-button" type="submit">Entrar <span>→</span></button>
                </form>
            </div>

            <div class="form-divider"><span>ou</span></div>

            <div class="form-box">
                <span class="form-label">CRIAR CONTA</span>
                <h2>Novo por aqui?</h2>
                <p class="form-description">Cadastre-se para começar.</p>

                <?php if ($cadastroErro): ?>
                    <div class="message error"><?= htmlspecialchars($cadastroErro) ?></div>
                <?php elseif ($cadastroSucesso): ?>
                    <div class="message success"><?= htmlspecialchars($cadastroSucesso) ?></div>
                <?php endif; ?>

                <form action="auth_process.php" method="POST" autocomplete="on">
                    <input type="hidden" name="acao" value="cadastro">

                    <label for="cadastro-email">E-mail</label>
                    <input id="cadastro-email" type="email" name="email" value="<?= htmlspecialchars($cadastroEmail) ?>" placeholder="voce@email.com" required autocomplete="email">

                    <label for="cadastro-senha">Senha</label>
                    <input id="cadastro-senha" type="password" name="senha" placeholder="Crie uma senha" required minlength="6" autocomplete="new-password">

                    <button class="secondary-button" type="submit">Criar minha conta <span>→</span></button>
                </form>
            </div>
        </section>
    </main>

    <p class="footer-note">Protegido por autenticação de dois fatores</p>
</body>
</html>
