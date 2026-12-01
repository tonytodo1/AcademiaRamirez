<?php
session_start();
require __DIR__ . '/db.php';

$usuario  = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';

$st = $con->prepare("SELECT password FROM usuarios WHERE usuario = ?");
$st->bind_param("s", $usuario);
$st->execute();
$fila = $st->get_result()->fetch_assoc();

if ($fila && password_verify($password, $fila['password'])) {
    session_regenerate_id(true);
    $_SESSION['usuario'] = $usuario;
    header("Location: pagina.php");
    exit;
}
echo "<script>alert('Usuario incorrecto');window.location.href='login.html';</script>";
