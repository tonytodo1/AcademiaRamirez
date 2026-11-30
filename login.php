<?php
    $host = "localhost";
    $user="root";
    $pass="";
    $db="academia";

   $con = mysqli_connect($host,$user,$password,$db)or die("Problemas al Conectar");
         mysqli_select_db($con,$db);

   //Trabajando con las variable
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $sql = mysqli_query($con,"SELECT * FROM academia WHERE usuario='".$usuario."' and password='".$password."'");
    $nr = mysqli_num_rows($sql);
    //Usamos las condiciones
   if($nr==1){
      header("location:pagina.html");
    }
    else{
       echo "<script>alert('Usuario incorrecto');</script>";
       echo "<script>window.location.href=('login.html');</script>";}
?>