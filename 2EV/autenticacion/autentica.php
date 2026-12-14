<?php
session_start();

if (isset($_POST["usuario"]) && isset($_POST["password"])) {
    if ($_POST["usuario"] === "stella" && $_POST["password"] === "1234") {
        $_SESSION["autenticado"] = true;
        $_SESSION["usuario"] = $_POST["usuario"];

        header("Location: aplicacionSegura.php");
        
    } else {
        header("Location: login.php?error=1");
    }
} else {
    header("Location: aplicacionSegura.php");
}
?>
