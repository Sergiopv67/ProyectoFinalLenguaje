<?php
include "conexion_bbdd.php";

$tipo = $_GET["tipo"];

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($tipo == "libro"){
        $titulo = $_POST["titulo"];
        $autor = $_POST["autor"];
        $genero = $_POST["genero"];
        $editorial = $_POST["editorial"];
        $paginas = $_POST["paginas"];
        $año = $_POST["año"];
        $precio = $_POST["precio"];
        $insert = "INSERT INTO LIBROS (TITULO, AUTOR, GENERO, EDITORIAL, PAGINAS, AÑO, PRECIO, RESERVADO)
                   VALUES ('$titulo', '$autor', '$genero', '$editorial', '$paginas', '$año', '$precio', '0')";
        $conexion->query($insert);
        header("Location: libros.php");
        exit();
    }
}
?>
<html>
<h3>Añadir nuevo libro</h3>
<form method="POST" action="">
    <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
    <input type="text" name="titulo" placeholder="Título" required>
    <input type="text" name="autor" placeholder="autor">
    <input type="text" name="genero" placeholder="genero">
    <input type="text" name="editorial" placeholder="editorial">
    <input type="text" name="paginas" placeholder="paginas">
    <input type="text" name="año" placeholder="año">
    <input type="text" name="precio" placeholder="precio">

<input type ="file" name="imagen" accept="image/*">

    <input type="submit" value="Añadir">
</form>
<a href="libros.php">Volver</a>
</html>