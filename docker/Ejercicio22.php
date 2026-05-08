<?php
/*  Inicializar las variables
    En primer lugar, debéis inicializar las siguientes variables con datos a utilizar.
    Pueden ser datos ficticios, no estáis obligados a poner datos reales.
*/
$nombre = $_POST ["nombre"];
$edad = $_POST["edad"]; //Variable por valor: Por ejemplo 30
$peso = $_POST["peso"]; //Variable por valor en kg. Por ejemplo 65.7. Está enformato String por lo que la deberás convertir
$altura = $_POST["altura"]; //Variable por valor en metros. Por ejemplo 1.80. Está enformato String por lo que la deberás convertir
$grasa_corporal = $_POST["grasa_corporal"];//Porcentaje de grasa corporal. Integer. Por ejemplo 25
$sexo = $_POST ["sexo"];
//Calcular el IMC. La fórmula sería: peso/ (altura)^2. Es decir, peso entre la estatura al cuadrado
$imc  = $peso / ($altura ** 2) ;

//Calcular el peso ideal. Puede ser altura * 100 y, al resultado, restarle 100.
$peso_ideal = ($altura * 100 - 100);

//Calcular el porcentaje de masa muscular (asumiendo que 100% - grasa corporal)
$masa_muscular = 100 - grasa_corporal;

//Crear un mensaje para mostrar los resultados al usuario, del tipo: Hola XXX, tienes XX años. Tu
//IMC es XX.XX, tu peso ideal es XX.XX kg y tu porcentaje de masa musuclar es XX%. A continuación
//se resumen los datos en la tabla.
//Si queréis limitar a 2 decimales alguna variable, por ejemplo el imc, lo podéis hacer con la fórmula
//number_format($imc, 2)
$mensaje = "Hola, $nombre! Tienes $edad años.";
//Para aclararos y no hacer una línea tan larga en el editor, podéis ir añadiendo información así:
$mensaje .= "<br>Tu IMC es" . number_format($imc, 2);
$mensaje .= "<br>Tu peso ideal es" . number_format($peso_ideal, 2) . "kg";
$mensaje .= "<br>Tu porcentaje de masa muscular es $masa_muscular%.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información personal</title>
    <style>
        body {
            font_family: "Comic Sans MS" Arial;
            margin-left: 40px;
            margin-right: 40px;

           /*Modificar el tipo de letra a Comic Sans MS o Arial y añadir margen a ambos lados*/
        }
        table {
            width: 50%;
            margin-top: 20px;
            border-collapse: collapse;
            /*Que ocupe la mitad del ancho de la página, 50% y dadle algún margen*/
        }
        table, th, td {
            border: 1px solid #444;
        }
        th {
            background-color: #ddd;
            text-align: center;
            padding:8px;
        }
        td {
            padding: 8px;
            text-align: center;
        }
        .rojo {
            color: red;
            font-weight: bold;
        }
            
        /* 
           Color a la tabla. Un tamaño al texto y una alineación.
           Añadir un borde a la tabla, de al menos 1px de grosor, y darle algún color.
           Un color diferente al fondo del encabezado de la tabla. */
    </style>
</head>
<body>
    <h1>Información personal</h1>
    <p>php echo $mensaje; ?<!-- Lugar para mostrar el mensjae de bienvenida --></p>

    <h2>Resultados Detallados</h2>
    <table>
        <tr>
            <th>Descripción</th>
            <th>Valor</th>
            <th>Tipo de dato</th>
        </tr>
        <tr>
            <td>Nombre</td>
            <td><?php echo $nombre; ?></td>
    </tr>
        <td>Edad</td>
        <td><?php echo $edad; ?></td>
        <td><?php echo gettype($edad); ?></td>
    </tr>
        <?php if(isset($peso)): ?>
    <tr>
        <td>Peso</td>
        <td class="<?php echo ($peso > $peso_ideal) ? 'rojo' : ''; ?>">
            <?php echo $peso . "kg"; ?>
    </td>
    <td><?php echo gettype($peso); ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td>Altura</td>
        <td><?php echo $altura . "m"; ?></td>
        <td><?php echo gettype($altura); ?></td>
    </tr>

    <tr>
        <td>IMC</td>
        <td><?php echo number_format($imc, 2); ?></td>
        <td><?php echo gettype($imc); ?></td>
    </tr>

    <tr>
        <td>Peso Ideal</td>
        <td><?php echo number_format($peso_ideal, 2) . "kg"; ?></td>
        <td><?php echo gettype($peso_ideal); ?></td>
    </tr>

    <tr>
        <td>Grasa Corporal</td>
        <td><?php echo $grasa_corporal . "%"; ?></td>
        <td><?php echo gettype($grasa_corporal); ?></td>
    </tr>

    <tr>
        <td>Masa Muscular</td>
        <td><?php echo $masa_muscular . "%"; ?></td>
        <td><?php echo gettype($masa_muscular); ?></td>
    </tr>

        <!--A la hora de mostrar el peso, si el peso es superior al peso idela,
            pintar ese dato en rojo para resaltarlo de alguna forma.-->
        <!--Añade otra columna que muestre el tipo del dato que muestras, para ello usa la 
            función gettype. Ejemplo: echo gettype($peso) -->
    </table>
</body>
</html>
