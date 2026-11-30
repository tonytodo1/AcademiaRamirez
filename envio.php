<?php
    $host = "localhost";
    $user="root";
    $pass="";
    $db="academia";

   $con = mysqli_connect($host,$user,$pass,$db)or die("Problemas al Conectar");
   mysqli_select_db($con,$db);

   //Trabajando con las variable
    $nombre = $_POST['nombre'];
    $direction = $_POST['direction'];
    $correo = $_POST['correo'];
    $comentario = $_POST['comentario'];
    $sql = "INSERT INTO datos VALUES ('$nombre','$direction','$correo','$comentario')";
    mysqli_query($con,$sql);
    $ejecutar = mysqli_query($con,$sql);
    //Usamos las condiciones
   if(!$ejecutar){
       echo "<script>alert('Problemas al enviar');</script>";
       echo "<script>window.location.href='index.html';</script>";}
    else{
       echo "<script>alert('Datos enviados correctamente');</script>";
       echo "<script>window.location.href='index.html';</script>";}
?>