<?php
$host = getenv('MYSQLHOST');
$port = getenv('MYSQLPORT');
$db   = getenv('MYSQLDATABASE');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');

$conexion = mysqli_connect($host, $user, $pass, $db, $port);

   //Trabajando con las variable
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $sql = mysqli_query($conexion,"SELECT * FROM academia WHERE usuario='".$usuario."' and password='".$password."'");
    $nr = mysqli_num_rows($sql);
    //Usamos las condiciones
   if($nr==1){
      header("location:pagina.html");
    }
    else{
       echo "<script>alert('Usuario incorrecto');</script>";
       echo "<script>window.location.href=('login.html');</script>";}
?>