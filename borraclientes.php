<?php
$mensaje="";
$userAdmin="";
$passAdmin="";
if($_POST){
	//DNI del cliente que queremos borrar
	$dni=isset($_POST["dni"])?$_POST["dni"]:"";
	//Datos del admin 
	$userAdmin=isset($_POST["admin_user"])?$_POST["admin_user"]:"";
	$passAdmin=isset($_POST["admin_pass"])?$_POST["admin_pass"]:"";
	//Nos conectamos a la base de datos del videoclub
require_once __DIR__ . '/config/db.php';
	$con->set_charset("utf8mb4");
	//Por si acaso, quitamos espacios alrededor del DNI
	$dni=trim($dni);
	//Si no han puesto DNI, mostramos mensaje y ya
	if($dni==""){
		$mensaje="No has indicado ningún DNI.";
	}else{
		//Comprobamos si existe un cliente con ese DNI
		$sqlCheck="select dni from clientes where dni='".$dni."'";
		$resCheck=$con->query($sqlCheck);
		if(!$resCheck||$resCheck->num_rows==0){
			$mensaje="No existe ningún cliente con ese DNI.";
		}else{
			//Borramos las pelis asociadas a ese cliente (si tiene alquileres guardados)
			$sqlDelPelis="delete from pelis where dni_usu='".$dni."'";
			$con->query($sqlDelPelis);
			//Borramos el usuario de la tabla usuarios (el login del cliente)
			$sqlDelUsuario="delete from usuarios where dnicli='".$dni."' and tipo='cliente'";
			$con->query($sqlDelUsuario);
			//Borramos el propio cliente de la tabla clientes
			$sqlDelCliente="delete from clientes where dni='".$dni."'";
			$resDelCliente=$con->query($sqlDelCliente);
			if($resDelCliente){
				$mensaje="Cliente y usuario asociados borrados correctamente.";
			}else{
				$mensaje="Ha habido un problema al borrar el cliente.";
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Borrar cliente</title>
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<!--Mostramos el mensaje que hayamos construido arriba -->
	<h2 style="text-align:center;"><?php echo $mensaje;?></h2>
	<!--Botón para volver al panel de administración-->
	<form action="comprueba.php" method="POST" id="loginform">
		<input type="hidden" name="user" value="<?php echo $userAdmin;?>">
		<input type="hidden" name="pass" value="<?php echo $passAdmin;?>">
		<button type="submit">Volver</button>
	</form>
</body>
</html>
