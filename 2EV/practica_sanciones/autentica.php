<?php
session_start();

if (isset($_POST['usuario']) && isset($_POST['password'])) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if ($usuario === 'jefe' && $password === 'jefe') {
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario'] = $usuario;
        $_SESSION['rol'] = 'jefe';

        header("Location: sanciona.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}