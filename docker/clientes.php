<?php




?>


<html>

    <h1>Listado de clientes</h1>
    <a href="formulario3.php">crear nuevos clientes</a>

    <ul>
        <?php foreach ($clientes as $cliente):?>
            <li><?= $Cliente["NOMBRE"]?>
                <a href="editar_usuario.php">Editar<?= $Cliente["ID"]?>Editar</a>
                <a href="borrar_usuario.php">Borrar<?= $Cliente["ID"]?>Borrar</a>
        </li>
            <?php endforeach; ?>
        </ul>


 




</html>