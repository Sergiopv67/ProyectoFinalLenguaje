<?php

    include "conexion_bbdd.php";

    $consulta = "SELECT * FROM CLIENTES";
    $resultado = $conexion->query($consulta);

    $clientes = $resultado->fetch_all(MYSQLI_ASSOC);

    $tipoTitulo = $_GET["tipo"]; //Si es libro o película

    $idTitulo = $_GET["id"]; //ID de la película a reservar


    //SOLO SE EEJCUTA CUANDO HAY UN POST DESDE ABAJO

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $fecha = date("Y-m-d");
        $idCliente = $_POST["idCliente"];
        if($tipoTitulo == "libro"){
            $insert = "INSERT INTO RESERVA (ID, ID_LIBRO, ID_PELICULA, FECHA_RESERVA) VALUES ('$idCliente', '$idTitulo', NULL, '$fecha')";
            $update = "UPDATE LIBROS SET RESERVADO = '1' WHERE ID = '$idTitulo'";
        } else {
            $insert = "INSERT INTO RESERVA (ID, ID_LIBRO, ID_PELICULA, FECHA_RESERVA) VALUES ('$idCliente', NULL, '$idTitulo', '$fecha')";
            $update = "UPDATE PELICULAS SET RESERVADO = '1' WHERE ID = '$idTitulo'";
        }
        //echo $update;
        $conexion->query($insert);
        $conexion->query($update);
    }



?>







<html>



   <table border="1">

    <tr>

      <th>Nombre</th>
      <th>Apellido</th>
</tr>


<?php foreach($clientes as $cliente): ?>

        <div>
            
         <tr>
            <td><?php echo $cliente["NOMBRE"]?></td>
            <td><?php echo $cliente["APELLIDOS"]?></td>  
          
            <td>
                <form method="POST">
                    <input style="display: none" type="number" value="<?php echo $cliente["ID"]?>" name="idCliente">
                    <input type="submit" value="Seleccionar">
                </form>
            </td>   
        
            
        </div>

            
        </div>

    <?php endforeach; ?>



</html>










