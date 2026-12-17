<?php
require_once 'seguridad.php';
require_once 'sanciones.php';

$alumnos = obtenerAlumnos();
$alumnoSeleccionado = '';
$sancionesAlumno = [];
$mensaje = '';

if (isset($_POST['codigo']) && isset($_POST['nuevo_estado'])) {
    $codigo = trim($_POST['codigo']);
    $nuevoEstado = trim($_POST['nuevo_estado']);
    $alumnoSeleccionado = trim($_POST['alumno']);

    cambiarEstadoSancion($codigo, $nuevoEstado);
    $mensaje = "Sanción #$codigo actualizada a estado: $nuevoEstado";
}
elseif (isset($_POST['alumno'])) {
    $alumnoSeleccionado = trim($_POST['alumno']);
}

if ($alumnoSeleccionado !== '') {
    $sancionesAlumno = obtenerSancionesPorAlumno($alumnoSeleccionado);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Ejecutar sanción</title>
</head>
<body>
    <h1>Ejecutar una sanción</h1>

    <form action="ejecutar.php" method="post">
        <label for="alumno">Selecciona un alumno:</label>
        <select id="alumno" name="alumno" required>
            <option value="">-- Elige un alumno --</option>
            <?php foreach ($alumnos as $alumno): ?>
                <option value="<?php echo htmlspecialchars($alumno['nombre']); ?>"
                    <?php echo ($alumnoSeleccionado === $alumno['nombre']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($alumno['nombre']) . ' (' . htmlspecialchars($alumno['curso']) . ')'; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Ver sanciones">
    </form>

    <?php if ($mensaje !== ''): ?>
        <p style="color: green;"><strong><?php echo htmlspecialchars($mensaje); ?></strong></p>
    <?php endif; ?>

    <?php if ($alumnoSeleccionado !== ''): ?>
        <h2>Sanciones de <?php echo htmlspecialchars($alumnoSeleccionado); ?></h2>

        <?php if (empty($sancionesAlumno)): ?>
            <p>Este alumno no tiene sanciones registradas.</p>
        <?php else: ?>
            <table border="1" cellpadding="6">
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Sanción</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($sancionesAlumno as $s): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($s['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($s['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($s['tipo']); ?></td>
                        <td><?php echo htmlspecialchars($s['sancion']); ?></td>
                        <td><?php echo htmlspecialchars($s['estado']); ?></td>
                        <td>
                            <?php if ($s['estado'] === 'P'): ?>
                                <form action="ejecutar.php" method="post" style="display:inline;">
                                    <input type="hidden" name="alumno" value="<?php echo htmlspecialchars($alumnoSeleccionado); ?>">
                                    <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($s['codigo']); ?>">
                                    <input type="hidden" name="nuevo_estado" value="EP">
                                    <input type="submit" value="Iniciar sanción">
                                </form>
                            <?php elseif ($s['estado'] === 'EP'): ?>
                                <form action="ejecutar.php" method="post" style="display:inline;">
                                    <input type="hidden" name="alumno" value="<?php echo htmlspecialchars($alumnoSeleccionado); ?>">
                                    <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($s['codigo']); ?>">
                                    <input type="hidden" name="nuevo_estado" value="C">
                                    <input type="submit" value="Finalizar sanción">
                                </form>
                            <?php else: ?>
                                Cumplida
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="sanciona.php">Volver al inicio</a></p>
</body>
</html>