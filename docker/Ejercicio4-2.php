<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados</title>
</head>
<body>

<?php


if (
    empty($_POST['lenguaje']) ||
    empty($_POST['que_es_php']) ||
    empty($_POST['extensiones']) ||
    empty($_POST['funcion_php']) ||
    empty($_POST['explicacion'])
) {
    echo "<h3>Error: Faltan datos obligatorios.</h3>";
    echo '<a href="formulario.php">Volver al formulario</a>';
    exit;
}


$nota = 0;
$resultados = []; 


$resultados[] = [
    "pregunta" => "¿Qué lenguaje prefieres?",
    "respuesta_usuario" => $_POST['lenguaje'],
    "respuesta_correcta" => "No aplica",
    "resultado" => "N/A"
];


$correcta_php = "lenguaje";
$acierto_php = ($_POST['que_es_php'] === $correcta_php);
if ($acierto_php) $nota++;

$resultados[] = [
    "pregunta" => "¿Qué es PHP?",
    "respuesta_usuario" => $_POST['que_es_php'],
    "respuesta_correcta" => $correcta_php,
    "resultado" => $acierto_php ? "Acierto" : "Fallo"
];


$correctas = [".php"];
$seleccionadas = $_POST['extensiones'];

$aciertos_ext = 0;
foreach ($seleccionadas as $ext) {
    if (in_array($ext, $correctas)) {
        $aciertos_ext++;
    }
}
$nota += $aciertos_ext;

$resultados[] = [
    "pregunta" => "Extensiones correctas para PHP",
    "respuesta_usuario" => implode(", ", $seleccionadas),
    "respuesta_correcta" => implode(", ", $correctas),
    "resultado" => $aciertos_ext > 0 ? "Acierto parcial ($aciertos_ext)" : "Fallo"
];


$resultados[] = [
    "pregunta" => "Escribe una función de PHP",
    "respuesta_usuario" => $_POST['funcion_php'],
    "respuesta_correcta" => "No aplica",
    "resultado" => "N/A"
];


$resultados[] = [
    "pregunta" => "Explica para qué sirve PHP",
    "respuesta_usuario" => $_POST['explicacion'],
    "respuesta_correcta" => "No aplica",
    "resultado" => "N/A"
];

echo "<h2>Resultados del formulario</h2>";

echo "<table border='1' cellpadding='10'>
        <tr>
            <th>Pregunta</th>
            <th>Respuesta del usuario</th>
            <th>Respuesta correcta</th>
            <th>Resultado</th>
        </tr>";

foreach ($resultados as $fila) {
    echo "<tr>
            <td>{$fila['pregunta']}</td>
            <td>{$fila['respuesta_usuario']}</td>
            <td>{$fila['respuesta_correcta']}</td>
            <td>{$fila['resultado']}</td>
          </tr>";
}

echo "<tr>
        <td colspan='3'><strong>Nota final</strong></td>
        <td><strong>$nota / 2</strong></td>
      </tr>";

echo "</table>";

echo "<p>Proceso completado correctamente.</p>";

?>

</body>
</html>