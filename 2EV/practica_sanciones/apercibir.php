<?php
require_once 'seguridad.php';
require_once 'sanciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $tipo    = isset($_POST['tipo']) ? trim($_POST['tipo']) : '';
    $sancion = isset($_POST['sancion']) ? trim($_POST['sancion']) : '';

    if ($nombre !== '' && $tipo !== '' && $sancion !== '') {
        agregarSancion($nombre, $tipo, $sancion);
        header("Location: sanciona.php");
        exit();
    }
}

$alumnos = obtenerAlumnos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Sancionar a un alumno</title>
</head>
<body>
    <h1>Sancionar a un alumno</h1>

    <form action="apercibir.php" method="post">
        <label for="nombre">Alumno:</label>
        <select id="nombre" name="nombre" required>
            <option value="">Selecciona un alumno</option>
            <?php foreach ($alumnos as $alumno): ?>
                <option value="<?php echo htmlspecialchars($alumno['nombre']); ?>">
                    <?php echo htmlspecialchars($alumno['nombre']) . ' (' . htmlspecialchars($alumno['curso']) . ')'; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <label for="tipo">Tipo de falta:</label>
        <input type="radio" id="tipoLeve" name="tipo" value="L" required>
        <label for="tipoLeve">Leve (L)</label>
        <input type="radio" id="tipoGrave" name="tipo" value="G" required>
        <label for="tipoGrave">Grave (G)</label>
        <input type="radio" id="tipoMuyGrave" name="tipo" value="MG" required>
        <label for="tipoMuyGrave">Muy Grave (MG)</label>
        <br><br>

        <label for="sancion">Sanción:</label>
        <input type="text" id="sancion" name="sancion" placeholder="Ej: Recreo, Copiar..." required>
        <br><br>

        <p>Estado inicial: <strong>Pendiente (P)</strong></p>

        <input type="submit" value="Guardar apercibimiento">
    </form>

    <p><a href="sanciona.php">Volver al inicio</a></p>
</body>
</html>