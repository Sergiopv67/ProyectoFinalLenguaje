<?php

    include "conexion_bbdd.php";

    $consulta = "SELECT * FROM USUARIOS";

    $resultado = $conexion->query($consulta);

    //print_r($resultado);

    $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);

    //print_r($usuarios);

    $usuario_post = $_POST["usuario"];
    $contraseña_post = hash("sha256", $_POST["password"]);//encriptar 

    foreach($usuarios as $usuario) {
        if($usuario["USER"] == $usuario_post && $usuario["PASS"] == $contraseña_post){
            header("Location: welcome.php");
            break;
        }
    }


?>