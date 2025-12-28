<?php
$mensaje="";
$userAdmin="";
$passAdmin="";
if($_POST){
	//Datos del nuevo administrador que viene del formulario
	$nombreusu=isset($_POST["nombreusu"])?$_POST["nombreusu"]:"";
	$passusu=isset($_POST["passusu"])?$_POST["passusu"]:"";
	$tipousu=isset($_POST["tipousu"])?$_POST["tipousu"]:"admin";
	//Datos del admin que está logueado
	$userAdmin=isset($_POST["user"])?$_POST["user"]:"";
	$passAdmin=isset($_POST["pass"])?$_POST["pass"]:"";
	//Limpiamos espacios en blanco
	$nombreusu=trim($nombreusu);
	$passusu=trim($passusu);
	//Nos conectamos a la base de datos del videoclub
	require_once __DIR__ . '/config/db.php';
//Comprobamos que no vengan campos en blanco
	if($nombreusu==""||$passusu==""){
		$mensaje="Rellena el nombre y la contraseña del administrador.";
	}else{
		//Miramos si ya existe un usuario con ese nombre
		$sqlExiste="select * from usuarios where usuario='".$nombreusu."'";
		$resExiste=$con->query($sqlExiste);
		if($resExiste&&$resExiste->num_rows>0){
			$mensaje="Ya existe un usuario con ese nombre.";
		}else{
			//Creamos el administrador nuevo
			$sqlInsert="insert into usuarios(usuario,clave,tipo,dnicli) values('".$nombreusu."','".$passusu."','admin',NULL)";
			$resInsert=$con->query($sqlInsert);
			if($resInsert){
				$mensaje="Administrador creado correctamente.";
			}else{
				$mensaje="Ha habido un problema al crear el administrador.";
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Crear admin</title>
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<!--Mostramos el mensaje que se haya generado arriba-->
	<h2 style="text-align:center;"><?php echo $mensaje;?></h2>
	<!--Botón para volver al panel de administración-->
	<form action="comprueba.php" method="POST" id="loginform">
		<input type="hidden" name="user" value="<?php echo $userAdmin;?>">
		<input type="hidden" name="pass" value="<?php echo $passAdmin;?>">
		<button type="submit">Volver</button>
	</form>
</body>
</html>