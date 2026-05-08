<?php


  $servidor = "bbdd";
    $usuario = "root";
    $contraseña = "bbddphp";
    $nombre_bbdd = "Proyecto";

$_SESSION['usuario'] = $nombreUsuario;
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}



$conexion = new mysqli($servidor, $usuario, $contraseña, $nombre_bbdd);

 if($conexion->connect_error){
        echo "Hubo un error: " . $conexion->connect_error;
    }









?>