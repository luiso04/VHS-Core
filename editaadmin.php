<?php
$mensaje="";
$userAdmin="";
$passAdmin="";
if($_POST){
	//ID del admin que queremos modificar
	$idusu=isset($_POST["idusu"])?(int)$_POST["idusu"]:0;
	//Nuevos datos para ese admin
	$nuevoUsuario=isset($_POST["nuevo_usuario"])?$_POST["nuevo_usuario"]:"";
	$nuevaClave=isset($_POST["nueva_clave"])?$_POST["nueva_clave"]:"";
	//Datos del admin que está logueado
	$userAdmin=isset($_POST["user"])?$_POST["user"]:"";
	$passAdmin=isset($_POST["pass"])?$_POST["pass"]:"";
	//Limpiamos espacios por si acaso
	$nuevoUsuario=trim($nuevoUsuario);
	$nuevaClave=trim($nuevaClave);
	//Conexión a la base de datos
	require_once __DIR__ . '/config/db.php';
//Comprobamos que no falten datos
	if($idusu==0){
		$mensaje="No has indicado qué administrador quieres modificar.";
	}
	else if($nuevoUsuario==""||$nuevaClave==""){
		$mensaje="Rellena el nuevo usuario y la nueva contraseña.";
	}
	else{
		//Miramos si el usuario con ese ID existe
		$sqlCheck="select tipo from usuarios where idusu=".$idusu;
		$resCheck=$con->query($sqlCheck);
		if(!$resCheck||$resCheck->num_rows==0){
			$mensaje="No existe un usuario con ese ID.";
		}else{
			$f=$resCheck->fetch_assoc();
			//Si el tipo no es admin, no tiene sentido usar este archivo
			if($f["tipo"]!="admin"){
				$mensaje="El ID seleccionado no pertenece a un administrador.";
			}else{
				//Antes de actualizar, comprobamos que el nuevo nombre de usuario no esté ya utilizado por otro usuario distinto de este ID
				$sqlUser="select * from usuarios where usuario='".$nuevoUsuario."' and idusu<>".$idusu;
				$resUser=$con->query($sqlUser);
				if($resUser&&$resUser->num_rows>0){
					//Ya hay alguien con ese usuario
					$mensaje="Ya existe un usuario con ese nombre. Elige otro.";
				}else{
					//Aquí ya sabemos que el nombre es libre, así que actualizamos usuario y clave
					$sqlUpdate="update usuarios set usuario='".$nuevoUsuario."',clave='".$nuevaClave."' where idusu=".$idusu." and tipo='admin'";
					$resUpdate=$con->query($sqlUpdate);
					if($resUpdate){
						$mensaje="Administrador actualizado correctamente.";
					}else{
						$mensaje="Ha habido un problema al actualizar el administrador.";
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
	<title>Editar admin</title>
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


