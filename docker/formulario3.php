<?php
include "conexion_bbdd.php";



if($_SERVER["REQUEST_METHOD"] == "POST"){
    if($tipo == "cliente"){
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellidos = $_POST["apellidos"];
        $dni = $_POST["dni"];
        $direccion = $_POST["direccion"];
        $poblacion = $_POST["poblacion"];
        $insert = "INSERT INTO CLIENTES (ID, NOMBRE, APELLIDOS, DNI, DIRECCION, POBLACION, RESERVADO)
                   VALUES ('$id', '$nombre', '$apellidos', '$dni', '$direccion', '$poblacion',  '0')";
        $conexion->query($insert);
        header("Location: clientes.php");
        exit();
    }
}
?>
<html>
<h3>Añadir nuevo cliente</h3>
<form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $tipo; ?>">
    <input type="text" name="nombre" placeholder="nombre" required>
    <input type="text" name="apellidos" placeholder="apellidos">
    <input type="text" name="dni" placeholder="dni">
    <input type="text" name="direccion" placeholder="direccion">
    <input type="text" name="poblacion" placeholder="poblacion">
    <input type="submit" value="Añadir">
</form>
<a href="clientes.php">Volver</a>
</html>