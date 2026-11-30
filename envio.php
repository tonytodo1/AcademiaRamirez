<?php
$host = getenv('MYSQLHOST');
$port = getenv('MYSQLPORT');
$db   = getenv('MYSQLDATABASE');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');

$conexion = mysqli_connect($host, $user, $pass, $db, $port);

   //Trabajando con las variable
    $nombre = $_POST['nombre'];
    $direction = $_POST['direction'];
    $correo = $_POST['correo'];
    $comentario = $_POST['comentario'];
    $sql = "INSERT INTO datos VALUES ('$nombre','$direction','$correo','$comentario')";
    mysqli_query($conexion,$sql);
    $ejecutar = mysqli_query($conexion,$sql);
    //Usamos las condiciones
   if(!$ejecutar){
       echo "<script>alert('Problemas al enviar');</script>";
       echo "<script>window.location.href='index.html';</script>";}
    else{
       echo "<script>alert('Datos enviados correctamente');</script>";
       echo "<script>window.location.href='index.html';</script>";}
?>