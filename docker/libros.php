<?php

    include "conexion_bbdd.php";

    $consulta = "SELECT * FROM LIBROS L LEFT JOIN AUTORES A ON L.AUTOR_ID = A.ID";

    $resultado = $conexion->query($consulta);

    $libros = $resultado->fetch_all(MYSQLI_ASSOC);

    //print_r($libros);

    if($_SERVER["REQUEST_METHOD"] == "GET"){

        $titulo = $_GET["titulo"] ?? "";
        $genero = $_GET["genero"] ?? "";
        $autor = $_GET["autor"] ?? "";
        $año = $_GET["año"] ?? "";

        $consulta = "SELECT * FROM LIBROS L
                     LEFT JOIN AUTORES A ON L.AUTOR_ID = A.ID
                     WHERE L.TITULO LIKE '%$titulo%' AND L.GENERO LIKE '%$genero%' AND A.AUTOR LIKE '%$autor%' AND L.AÑO LIKE '%$año%'";
        
        echo $consulta;
        
        $resultado = $conexion->query($consulta);

        $libros = $resultado->fetch_all(MYSQLI_ASSOC);

    }

?>

<html>

    <form method="GET" action="">
        <input type="text" name="titulo" placeholder="Título">        
        <input type="text" name="genero" placeholder="Genero">  
        <input type="text" name="autor" placeholder="Autor">
        <input type="text" name="año" placeholder="Año">
        <input type="submit" value="filtrar">
    </form>
    
     <a href = "formulario2.php?tipo=libro">añadir nuevo libro</a>



    <table border="1">

    <tr>

      <th>Título</th>
      <th>Autor</th>
      <th>Genero</th>
      <th>Editorial</th>
      <th>Paginas</th>
      <th>Año</th>
      <th>Precio</th>
      <th>Estado</th>
      <th>Reservar/Devolver</th>
      <th>Foto</th>

</tr>

    <?php foreach($libros as $libro): ?>

<?php
$id = $libro["ID"];

$consultaReserva = "SELECT * FROM RESERVA WHERE ID_LIBRO = $id";
$resultadoReserva = $conexion->query($consultaReserva);
?>

        <div>
          <tr>
            <td><?php echo $libro["TITULO"]?></td>
            <td><?php echo $libro["AUTOR"]?></td>  
            <td><?php echo $libro["GENERO"]?></td>  
            <td><?php echo $libro["EDITORIAL"]?></td>  
            <td><?php echo $libro["PAGINAS"]?></td>  
            <td><?php echo $libro["AÑO"]?></td> 
            <td><?php echo $libro["PRECIO"]?></td>  
            <td>
                <input type = "checkbox" <?php echo $libro["RESERVADO"] == "1" ? "checked" : ""; ?> disabled>
              <?php echo $libro["RESERVADO"] == "1" ? "Reservado" : "Disponible"; ?>
            </td>
            <td>

<?php
if($libro["RESERVADO"] == "0")
{
?>
<a href="reservar.php?tipo=libro&id=<?php echo $libro["ID"] ?>">
Reservar
</a>

<?php
}
else
{
?>

<a href="devolver.php?tipo=libro&id=<?php echo $libro["ID"] ?>">
Devolver
</a>

<?php
}
?>

</td> 



  <td>
        <?php if($libro["IMAGEN"]): ?>
            <img src="<?php echo $libro['IMAGEN']; ?>" alt="<?php echo $libro['TITULO']; ?>" width="80">
        <?php else: ?>
            <img src="assets/img/sin-imagen.png" alt="sin imagen" width="80">
            <?php endif; ?>
        </td>

        
        </tr>

          
          


            
        </div>

    <?php endforeach; ?>
  
</html>




