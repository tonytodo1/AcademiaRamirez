<?php
require __DIR__ . '/db.php';

$nombre     = trim($_POST['nombre'] ?? '');
$direccion  = trim($_POST['direction'] ?? '');
$correo     = trim($_POST['correo'] ?? '');
$comentario = trim($_POST['comentario'] ?? '');

try {
    $st = $con->prepare("INSERT INTO datos (nombre, direccion, correo, comentario) VALUES (?, ?, ?, ?)");
    $st->bind_param("ssss", $nombre, $direccion, $correo, $comentario);
    $st->execute();
    $msg = 'Datos enviados correctamente';
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $msg = 'Problemas al enviar';
}
echo "<script>alert(" . json_encode($msg) . ");window.location.href='index.html';</script>";
