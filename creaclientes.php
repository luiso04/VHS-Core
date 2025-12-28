<?php
$mensaje="";
$userAdmin="";
$passAdmin="";
if($_POST){
	//Datos del nuevo cliente que vienen del formulario
	$dni=isset($_POST["dni"])?$_POST["dni"]:"";
	$nombre=isset($_POST["nombre"])?$_POST["nombre"]:"";
	$apellidos=isset($_POST["apellidos"])?$_POST["apellidos"]:"";
	$userCliente=isset($_POST["user"])?$_POST["user"]:"";
	$passCliente=isset($_POST["pass"])?$_POST["pass"]:"";
	//Datos del admin
	$userAdmin=isset($_POST["admin_user"])?$_POST["admin_user"]:"";
	$passAdmin=isset($_POST["admin_pass"])?$_POST["admin_pass"]:"";
	//Quitamos espacios por delante y por detrás
	$dni=trim($dni);
	$nombre=trim($nombre);
	$apellidos=trim($apellidos);
	$userCliente=trim($userCliente);
	$passCliente=trim($passCliente);
	//Nos conectamos a la base de datos del videoclub
	require_once __DIR__ . '/config/db.php';
//Comprobamos que no falte ningún dato importante
	if($dni==""||$nombre==""||$apellidos==""||$userCliente==""||$passCliente==""){
		$mensaje="Rellena todos los datos del cliente.";
	}else{
		//Miramos si ya existe un usuario con ese nombre
		$sqlUser="select * from usuarios where usuario='".$userCliente."'";
		$resUser=$con->query($sqlUser);
		if($resUser&&$resUser->num_rows>0){
			$mensaje="Ya existe un usuario con ese nombre.";
		}else{
			//Miramos si el DNI ya está registrado como cliente
			$sqlDniCli="select * from clientes where dni='".$dni."'";
			$resDniCli=$con->query($sqlDniCli);
			if($resDniCli&&$resDniCli->num_rows>0){
				$mensaje="Ese DNI ya está registrado como cliente.";
			}else{
				//Miramos si el DNI ya está asociado a algún usuario
				$sqlDniUsu="select * from usuarios where dnicli='".$dni."'";
				$resDniUsu=$con->query($sqlDniUsu);
				if($resDniUsu&&$resDniUsu->num_rows>0){
					$mensaje="Ese DNI ya está asociado a un usuario.";
				}else{
					//Si todo está bien, creamos primero el cliente (por la clave foránea)
					$sqlInsCli="insert into clientes(dni,nombre,apellidos) values('".$dni."','".$nombre."','".$apellidos."')";
					$resInsCli=$con->query($sqlInsCli);
					if($resInsCli){
						//Creamos el usuario tipo cliente
						$sqlInsUsu="insert into usuarios(usuario,clave,tipo,dnicli) values('".$userCliente."','".$passCliente."','cliente','".$dni."')";
						$resInsUsu=$con->query($sqlInsUsu);
						if($resInsUsu){
							//Creamos entrada inicial en pelis para ese cliente
							$sqlInsPelis="insert into pelis(dni_usu,id_peli) values('".$dni."','')";
							$con->query($sqlInsPelis);
							$mensaje="Cliente y usuario creados correctamente.";
						}else{
							$mensaje="Ha habido un problema al crear el usuario cliente.";
						}
					}else{
						$mensaje="Ha habido un problema al crear el cliente.";
					}
				}
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Crear cliente</title>
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<!--Mostramos el mensaje que se haya generado arriba-->
	<h2 style="text-align:center;"><?php echo $mensaje;?></h2>
	<!--Volver al panel de administración-->
	<form action="comprueba.php" method="POST" id="loginform">
		<input type="hidden" name="user" value="<?php echo $userAdmin;?>">
		<input type="hidden" name="pass" value="<?php echo $passAdmin;?>">
		<button type="submit">Volver</button>
	</form>
</body>
</html>
