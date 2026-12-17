<?php
require_once 'seguridad.php';
require_once 'sanciones.php';

$sanciones = obtenerSanciones();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Listado de sanciones</title>
</head>
<body>
    <h1>Listado de sanciones</h1>

    <table border="1" cellpadding="6">
        <tr>
            <th>Código</th>
            <th>Alumno</th>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Sanción</th>
            <th>Estado</th>
        </tr>
        <?php foreach ($sanciones as $s): ?>
            <tr>
                <td><?php echo htmlspecialchars($s['codigo']); ?></td>
                <td><?php echo htmlspecialchars($s['nombre']); ?></td>
                <td><?php echo htmlspecialchars($s['fecha']); ?></td>
                <td><?php echo htmlspecialchars($s['tipo']); ?></td>
                <td><?php echo htmlspecialchars($s['sancion']); ?></td>
                <td><?php echo htmlspecialchars($s['estado']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="sanciona.php">Volver al inicio</a></p>
</body>
</html>