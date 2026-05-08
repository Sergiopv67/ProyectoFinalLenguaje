<?php

    include "conexion_bbdd.php";

    $consulta = "SELECT * FROM PELICULAS";

    $resultado = $conexion->query($consulta);

    $peliculas = $resultado->fetch_all(MYSQLI_ASSOC);

    //print_r($libros);

        if($_SERVER["REQUEST_METHOD"] == "GET"){

        $titulo = isset($_GET["titulo"]) ? $_GET["titulo"] : "";
        $genero = isset($_GET["genero"]) ? $_GET["genero"] : "";
        $director = isset($_GET["director"]) ? $_GET["director"] : "";
        $año = isset($_GET["año"]) ? $_GET["año"] : "";


        $consulta = "SELECT * FROM PELICULAS 
                     WHERE TITULO LIKE '%$titulo%' AND GENERO LIKE '%$genero%' AND DIRECTOR LIKE '%$director%' AND AÑO_ESTRENO LIKE '%$año%'";
        
        echo $consulta;
        
        $resultado = $conexion->query($consulta);

        $peliculas = $resultado->fetch_all(MYSQLI_ASSOC);

        }
?>

<html>

     <form method="GET" action="">
        <input type="text" name="titulo" placeholder="Título">          
        <input type="text" name="genero" placeholder="Genero">      
        <input type="text" name="director" placeholder="Director"> 
        <input type="text" name="año" placeholder="Año">
        <input type="submit" value="filtrar">
    </form> 
    
    <a href = "formulario.php?tipo=pelicula">añadir nueva pelicula</a>


    <table border="1">

    <tr>

      <th>Título</th>
      <th>Año_estreno</th>
     <th>Director</th>
     <th>Actores</th>
      <th>Genero</th>
     <th>Tipo_adaptacion</th>
     <th>Adaptacion_id</th>
     <th>Estado</th>
     <th>Reservar/Devolver</th>
     <th>Foto</th>
</tr>


    <?php foreach($peliculas as $pelicula): ?>

        <div>
            
         <tr>
            <td><?php echo $pelicula["TITULO"]?></td>
            <td><?php echo $pelicula["AÑO_ESTRENO"]?></td>  
            <td><?php echo $pelicula["DIRECTOR"]?></td>  
            <td><?php echo $pelicula["ACTORES"]?></td>  
            <td><?php echo $pelicula["GENERO"]?></td>  
            <td><?php echo $pelicula["TIPO_ADAPTACION"]?></td> 
            <td><?php echo $pelicula["ADAPTACION_ID"]?></td>
            <td>
                <input type = "checkbox" <?php echo $pelicula["RESERVADO"] == "1" ? "checked" : ""; ?> disabled>
              <?php echo $pelicula["RESERVADO"] == "1" ? "Reservado" : "Disponible"; ?>
            </td>
            <td>

<?php
if($pelicula["RESERVADO"] == "0")
{
?>

<a href="reservar.php?tipo=pelicula&id=<?php echo $pelicula["ID"] ?>">
Reservar
</a>

<?php
}
else
{
?>

<a href="devolver.php?tipo=pelicula&id=<?php echo $pelicula["ID"] ?>">
Devolver
</a>

<?php
}
?>

</td>       


  <td>
        <?php if($pelicula["IMAGEN"]): ?>
            <img src="<?php echo $pelicula['IMAGEN']; ?>" alt="<?php echo $pelicula['TITULO']; ?>" width="80">
        <?php else: ?>
            <img src="assets/img/sin-imagen.png" alt="sin imagen" width="80">
            <?php endif; ?>
        </td>

        
        </tr>


        

            
      

            
       

    <?php endforeach; ?>
  
</html>


