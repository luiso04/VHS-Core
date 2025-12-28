<?php
$mensaje="";
$userAdmin="";
$passAdmin="";
if($_POST){
	//DNI del cliente que queremos modificar
	$dni=isset($_POST["dni"])?$_POST["dni"]:"";
	//Nuevos datos de cliente
	$nuevoNombre=isset($_POST["nuevo_nombre"])?$_POST["nuevo_nombre"]:"";
	$nuevosApellidos=isset($_POST["nuevos_apellidos"])?$_POST["nuevos_apellidos"]:"";
	//Posibles nuevos datos de usuario
	$nuevoUsuario=isset($_POST["nuevo_usuario"])?$_POST["nuevo_usuario"]:"";
	$nuevaClave=isset($_POST["nueva_clave"])?$_POST["nueva_clave"]:"";
	//Datos del admin logueado
	$userAdmin=isset($_POST["admin_user"])?$_POST["admin_user"]:"";
	$passAdmin=isset($_POST["admin_pass"])?$_POST["admin_pass"]:"";
	//Limpiamos espacios por si acaso
	$dni=trim($dni);
	$nuevoNombre=trim($nuevoNombre);
	$nuevosApellidos=trim($nuevosApellidos);
	$nuevoUsuario=trim($nuevoUsuario);
	$nuevaClave=trim($nuevaClave);
	//Conexión con la base de datos del videoclub
	require_once __DIR__ . '/config/db.php';
//Comprobamos que venga DNI, nombre y apellidos
	if($dni==""||$nuevoNombre==""||$nuevosApellidos==""){
		$mensaje="Rellena el DNI, el nombre y los apellidos del cliente.";
	}else{
		//Actualizamos nombre y apellidos del cliente
		$sqlCli="update clientes set nombre='".$nuevoNombre."',apellidos='".$nuevosApellidos."' where dni='".$dni."'";
		$resCli=$con->query($sqlCli);
		if($resCli){
			$mensaje="Datos del cliente actualizados correctamente.";
			//Si quieren tocar usuario y/o contraseña del cliente
			if($nuevoUsuario!=""||$nuevaClave!=""){
				//CASO 1: han puesto nuevo nombre de usuario (puede venir con o sin nueva clave)
				if($nuevoUsuario!=""){
					//Miramos si ese usuario ya existe para otro cliente
					$sqlCheckUser="select * from usuarios where usuario='".$nuevoUsuario."' and dnicli<>'".$dni."'";
					$resCheckUser=$con->query($sqlCheckUser);
					if($resCheckUser&&$resCheckUser->num_rows>0){
						//El nombre de usuario ya existe
						$mensaje.=" El nombre de usuario indicado ya está en uso y no se ha cambiado.";
						//Pero si han puesto solo una nueva contraseña, sí la podemos actualizar
						if($nuevaClave!=""){
							$sqlUpdPassSolo="update usuarios set clave='".$nuevaClave."' where dnicli='".$dni."' and tipo='cliente'";
							$con->query($sqlUpdPassSolo);
							$mensaje.=" Solo se ha actualizado la contraseña del usuario.";
						}
					}else{
						//Aquí sí podemos cambiar usuario y/o contraseña
						$campos="";
						if($nuevoUsuario!=""){
							$campos.="usuario='".$nuevoUsuario."'";
						}
						if($nuevaClave!=""){
							if($campos!=""){
								$campos.=",";
							}
							$campos.="clave='".$nuevaClave."'";
						}
						if($campos!=""){
							$sqlUpdUsu="update usuarios set ".$campos." where dnicli='".$dni."' and tipo='cliente'";
							$resUpdUsu=$con->query($sqlUpdUsu);
							if($resUpdUsu){
								$mensaje.="Usuario asociado actualizado correctamente.";
							}else{
								$mensaje.="Ha habido un problema al actualizar el usuario.";
							}
						}
					}
				}
				//CASO 2: no quieren cambiar el nombre de usuario, solo la contraseña
				else{
					if($nuevaClave!=""){
						$sqlUpdPass="update usuarios set clave='".$nuevaClave."' where dnicli='".$dni."' and tipo='cliente'";
						$resUpdPass=$con->query($sqlUpdPass);
						if($resUpdPass){
							$mensaje.=" Contraseña del usuario actualizada correctamente.";
						}else{
							$mensaje.=" Ha habido un problema al actualizar la contraseña del usuario.";
						}
					}
				}
			}
		}else{
			$mensaje="Ha habido un problema al actualizar los datos del cliente.";
		}
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Editar cliente</title>
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<!--Mostramos el mensaje que hemos construido arriba-->
	<h2 style="text-align:center;"><?php echo $mensaje;?></h2>
	<!--Volver al panel de administración-->
	<form action="comprueba.php" method="POST" id="loginform">
		<input type="hidden" name="user" value="<?php echo $userAdmin;?>">
		<input type="hidden" name="pass" value="<?php echo $passAdmin;?>">
		<button type="submit">Volver</button>
	</form>
</body>
</html>