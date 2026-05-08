<?php

include "conexion_bbdd.php";

$id = $_GET["id"];
$tipo = $_GET["tipo"];

if($tipo == "pelicula"){
    //$consulta = "DELETE FROM RESERVAS WHERE ID_PELICULA = $id";
    $consulta = "UPDATE PELICULAS SET RESERVADO = '0' WHERE ID = '$id'";
    $pagina = "peliculas.php";
}else{
    //$consulta = "DELETE FROM RESERVAS WHERE ID_LIBRO = $id";
    $consulta = "UPDATE LIBROS SET RESERVADO = '0' WHERE ID = '$id'";
    $pagina = "libros.php";
}

$conexion->query($consulta);

header("Location: $pagina");

if($tipo == "libro"){
    //$consulta = "DELETE FROM RESERVAS WHERE ID_PELICULA = $id";
    $consulta = "UPDATE LIBROS SET RESERVADO = '0' WHERE ID = '$id'";
    $pagina = "libros.php";
}else{
    //$consulta = "DELETE FROM RESERVAS WHERE ID_LIBRO = $id";
    $consulta = "UPDATE LIBROS SET RESERVADO = '0' WHERE ID = '$id'";
    $pagina = "libros.php";
}

$conexion->query($consulta);

?>