<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Preguntas</title>
</head>
<body>
    <h2>Cuestionario de Programación</h2>

    <form action="Ejercicio4-2.php" method="POST">

        <label>1. ¿Qué lenguaje prefieres?</label><br>
        <select name="lenguaje">
            <option value="">-- Selecciona --</option>
            <option value="PHP">PHP</option>
            <option value="JavaScript">JavaScript</option>
            <option value="Python">Python</option>
        </select>
        <br><br>

        <label>2. ¿Qué es PHP?</label><br>
        <input type="radio" name="que_es_php" value="lenguaje"> Lenguaje de programación<br>
        <input type="radio" name="que_es_php" value="base_datos"> Base de datos<br>
        <input type="radio" name="que_es_php" value="navegador"> Navegador<br>
        <br>

        <label>3. ¿Qué extensiones pertenecen a archivos PHP?</label><br>
        <input type="checkbox" name="extensiones[]" value=".php"> .php<br>
        <input type="checkbox" name="extensiones[]" value=".html"> .html<br>
        <input type="checkbox" name="extensiones[]" value=".css"> .css<br>
        <br>

        <label>4. Escribe una función de PHP que conozcas:</label><br>
        <input type="text" name="funcion_php">
        <br><br>

        <label>5. Explica brevemente para qué sirve PHP:</label><br>
        <textarea name="explicacion" rows="4" cols="40"></textarea>
        <br><br>

        <input type="submit" value="Enviar">
    </form>

</body>
</html>