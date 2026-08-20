<?php
session_start();
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$acao = $_POST['acao'] ?? '';
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($acao === 'login') {
    if ($email === '' || $senha === '') {
        $_SESSION['login_erro'] = 'Preencha todos os campos para entrar.';
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['temp_usuario_id'] = $usuario['id'];
        $_SESSION['usuario_email'] = $usuario['email'];
        header('Location: verificacao_nfc.php');
        exit;
    }

    $_SESSION['login_erro'] = 'E-mail ou senha incorretos.';
    header('Location: index.php');
    exit;
}

if ($acao === 'cadastro') {
    $_SESSION['cadastro_email'] = $email;

    if ($email === '' || $senha === '') {
        $_SESSION['cadastro_erro'] = 'Preencha todos os campos para criar sua conta.';
        header('Location: index.php');
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['cadastro_erro'] = 'Digite um e-mail válido.';
        header('Location: index.php');
        exit;
    }

    if (strlen($senha) < 6) {
        $_SESSION['cadastro_erro'] = 'A senha precisa ter pelo menos 6 caracteres.';
        header('Location: index.php');
        exit;
    }

    $check = $pdo->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $check->execute([$email]);

    if ($check->fetch()) {
        $_SESSION['cadastro_erro'] = 'Este e-mail já está cadastrado.';
        header('Location: index.php');
        exit;
    }

    try {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO usuarios (email, senha) VALUES (?, ?)');
        $stmt->execute([$email, $senhaHash]);

        unset($_SESSION['cadastro_email'], $_SESSION['cadastro_erro']);
        $_SESSION['cadastro_sucesso'] = 'Conta criada com sucesso! Agora faça seu login.';
    } catch (PDOException $e) {
        $_SESSION['cadastro_erro'] = 'Não foi possível criar a conta. Tente novamente.';
    }

    header('Location: index.php');
    exit;
}

$_SESSION['login_erro'] = 'Ação inválida.';
header('Location: index.php');
exit;
