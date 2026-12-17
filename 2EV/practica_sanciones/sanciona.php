<?php
require_once 'seguridad.php';
require_once 'sanciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Control de Sanciones</title>
</head>
<body>
    <h1>Sistema de Control de Sanciones</h1>
    <p>Hellowwww, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>!</p>

    <ul>
        <li><a href="apercibir.php">Apercibir a un alumno</a></li>
        <li><a href="ejecutar.php">Ejecutar una sanción</a></li>
        <li><a href="listado.php">Listado de sanciones</a></li>
    </ul>

    <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>