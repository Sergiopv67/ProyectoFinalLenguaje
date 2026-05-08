<?php
	//$nombre = "Sergio";
	//echo "Hola" . $nombre;
	//echo "Hola $nombre";
	session_start();
	
	$array = ["admin", "sergio", "pepe"];
	//for($i=0; $i<count($array); $i++){
		//echo $array[$i] . "<br>";
	//}
	//foreach($array as $usuario){
	//	echo $usuario . "<br>";
		
	//}
	//echo $usuario;
	
	$array2 = [
		"admin" => "1234",
		"sergio" => "1234",
		"pepe" => "1234"
	];
	/*foreach($array2 as $usuario => $contraseña){
		echo "$usuario $contraseña<br>";
		
	}*/
	
	
	
	$nombre = $_POST["nombre"] ?? "";
	$contraseña = $_POST["contraseña"] ?? "";
	$tipoUsuario = $_POST["tipo_usuario"] ?? "";
	
	$_SESSION["tipo_usuario"] = $tipoUsuario;

	$error = false;
	if($_SERVER["REQUEST_METHOD"] == "POST") {	
		foreach($array2 as $usuario => $password){
			if($usuario == $nombre && $password == $contraseña){
				header("Location: home.php");
				break;
			}else {
				$error = true;
			}
		
	}
	//admin		1234
		/*foreach($array as $usuario){
			if($usuario == $nombre){
				
		}*/
	/*if($nombre == "admin" && $contraseña == "1234"){
		header("Location: home.php");
	}else{
		$error = true;
	}*/
	}
	
?>

<html>

	<head>
	</head>
	
	<body>
		<h1>Hola <?php echo $nombre ?></h1>
		<h1>Hola <?= $nombre ?></h1>
		
		
		
		<form action = "" method="POST">
			<p>Nombre: <input type="text" name="nombre" required></p>
			<p>Contraseña: <input type="password" name="contraseña"></p>
			<select name="tipo_usuario">
				<option value="admin">Administrador</option>
				<option value="cliente">Cliente</option>
			</select>
			<select name= "sexo">
				<option value="hombre">Hombre</option>
				<option value="mujer">Mujer</option>
			</select>
			<br>
			<input type="submit">
		</form>
		<?php if($error): ?>
		<p>Ha fallado el inicio de sesión</p>
		<?php endif; ?>
	</body>
	
</html>