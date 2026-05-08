<?php

	session_start();
	
	$tipoUsuario = $_SESSION["tipo_usuario"];
	
	echo $tipoUsuario;

?>




<html>


	<head></head>
	
	<body>
		<?php if($tipoUsuario == "admin"): ?>
			<h1>Página principal</h1>
			<p>Eres administrador</p>
		<?php else: ?>
			<h1>Usuario cliente</h1>
			<p>Eres cliente</p>
		<?php endif; ?>
	</body>
	
</html>