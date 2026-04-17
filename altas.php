<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta realizada</title>
</head>
<body>
<?php
$usuario = $_POST['usu'] ?? '';
$clave = $_POST['clave'] ?? '';
$nombre = $_POST['nombre'] ?? '';

$conexion = mysqli_connect('localhost', 'root', '');
if (!$conexion) {
    die('ERROR: No se pudo conectar con MySQL.');
}

$db = mysqli_select_db($conexion, 'ejemplo');
if (!$db) {
    die('ERROR: No se pudo seleccionar la base de datos ejemplo.');
}

$sql = "INSERT INTO acceso (login, clave, nombre) VALUES ('" . mysqli_real_escape_string($conexion, $usuario) . "', md5('" . mysqli_real_escape_string($conexion, $clave) . "'), '" . mysqli_real_escape_string($conexion, $nombre) . "')";
$resul = mysqli_query($conexion, $sql);

if ($resul) {
    echo '<h1>Alta realizada correctamente</h1>';
    echo '<p>Usuario insertado: <b>' . htmlspecialchars($usuario) . '</b></p>';
} else {
    echo '<h1>Error en el alta</h1>';
    echo '<p>' . htmlspecialchars(mysqli_error($conexion)) . '</p>';
}

mysqli_close($conexion);
?>
<p><a href="altas.html">Volver a altas</a></p>
<p><a href="index.html">Volver al inicio</a></p>
</body>
</html>
