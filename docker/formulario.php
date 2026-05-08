<?php
include "conexion_bbdd.php";

$tipo = $_GET["tipo"];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($tipo == "pelicula"){
        $titulo = $_POST["titulo"];
        $año = $_POST["año"];
        $director = $_POST["director"];
        $actores = $_POST["actores"];
        $genero = $_POST["genero"];
        $tipo_adaptacion = $_POST["tipo_adaptacion"];
        $adaptacion_id = $_POST["adaptacion_id"];
        $insert = "INSERT INTO PELICULAS (TITULO, AÑO_ESTRENO, DIRECTOR, ACTORES, GENERO, TIPO_ADAPTACION, ADAPTACION_ID, RESERVADO)
                   VALUES ('$titulo', '$año', '$director', '$actores', '$genero', '$tipo_adaptacion', '$adaptacion_id', '0')";
        $conexion->query($insert);
        header("Location: peliculas.php");
        exit();
    }
}
?>
<html>
<h3>Añadir nueva película</h3>



<form method="POST" action="" enctype="multipart/form-data">    

    <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
    <input type="text" name="titulo" placeholder="Título" required>
    <input type="text" name="año" placeholder="Año">
    <input type="text" name="director" placeholder="Director">
    <input type="text" name="actores" placeholder="Actores">
    <input type="text" name="genero" placeholder="Género">
    <input type="text" name="tipo_adaptacion" placeholder="Tipo adaptación">
    <input type="text" name="adaptacion_id" placeholder="Adaptación ID">

    <input type ="file" name="imagen" accept="image/*">


    <input type="submit" value="Añadir">


</form>
<a href="peliculas.php">Volver</a>
</html>

