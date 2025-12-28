<?php
if($_POST){
	//ID del administrador a borrar
	$idusu=$_POST['idusu']??'';
	//Credenciales del admin
	$userAdmin=$_POST['user']??'';
	$passAdmin=$_POST['pass']??'';
	//Conexión a la base de datos
require_once __DIR__ . '/config/db.php';
	$con->set_charset("utf8mb4");
	//Comprobamos que el usuario existe y es de tipo admin
	$sqlCheck="SELECT tipo FROM usuarios WHERE idusu=".intval($idusu)." LIMIT 1";
	$resCheck=$con->query($sqlCheck);
	if(!$resCheck||$resCheck->num_rows==0){
		$mensaje="No existe un usuario con ese ID.";
	}else{
		$f=$resCheck->fetch_assoc();
		if($f['tipo']!='admin'){
			$mensaje="El ID seleccionado no pertenece a un administrador.";
		}else{
			//Contamos cuántos administradores hay en total
			$sqlCount="SELECT COUNT(*) AS total FROM usuarios WHERE tipo='admin'";
			$resCount=$con->query($sqlCount);
			$row=$resCount->fetch_assoc();
			$totalAdmins=(int)$row['total'];
			//Si solo hay un admin, no permitimos borrarlo
			if($totalAdmins<=1){
				$mensaje="No se puede borrar el único administrador del sistema.";
			}else{
				//Borramos el administrador indicado
				$sqlDelete="DELETE FROM usuarios WHERE idusu=".intval($idusu)." AND tipo='admin'";
				if($con->query($sqlDelete)){
					$mensaje="Administrador borrado correctamente.";
				}else{
					$mensaje="Error al borrar administrador: ".$con->error;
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
	<title>Borrar admin</title>
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<h2 style="text-align:center;"><?php echo $mensaje??'';?></h2>
	<!--Botón para volver al panel de administración-->
	<form action="comprueba.php" method="POST" id="loginform">
		<input type="hidden" name="user" value="<?php echo $userAdmin;?>">
		<input type="hidden" name="pass" value="<?php echo $passAdmin;?>">
		<button type="submit">Volver</button>
	</form>
</body>
</html>
