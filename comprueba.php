<?php
$mensaje="";
$tipousu="";
$user="";
$pass="";
//Comprobamos si vienen datos
if($_POST){
	//Credenciales recibidas
	$user=isset($_POST["user"])?$_POST["user"]:"";
	$pass=isset($_POST["pass"])?$_POST["pass"]:"";
	$table="usuarios";
	//Conexión
	require_once __DIR__ . '/config/db.php';
//Buscamos el tipo de usuario
	$sqlTipo="select tipo from ".$table." where usuario='".$user."' and clave='".$pass."'";
	$resTipo=$con->query($sqlTipo);
	if($resTipo&&$resTipo->num_rows>0){
		$filaTipo=$resTipo->fetch_array();
		$tipousu=$filaTipo[0];	//"admin" o "cliente"
	}else{
		$mensaje="Usuario o contraseña incorrectos.";
	}
}else{
	$mensaje="No se han recibido datos de login.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>📼 VHS CORE</title>
	<meta charset="utf-8" />
	<meta name="description">
	<link rel="stylesheet" href="css/user.css" />
	<link rel="shortcut icon" href="/favicon.ico" />
</head>
<body>
	<header>
		<h1>📼 VHS CORE</h1>
	</header>
	<!--Botón para cerrar sesión-->
	<form name="form1" method="post" action="index.php">
		<label class="logoutLblPos">
			<input name="submit2" type="submit" id="submit2" value="Salir">
		</label>
	</form>
	<?php
	//Si ha habido algún problema con el login, mostramos el mensaje
	if($mensaje!=""){
		echo"<h2 style='text-align:center;'>".$mensaje."</h2>";
	}else{
		if($tipousu=="cliente"){
			?>
			<!--Si el usuario es cliente, le pedimos su DNI para seguir-->
			<form id="loginform" action="vistos.php" method="POST">
				<table>
					<tr>
						<td>Introduce el DNI</td>
						<!--Validamos el formato del DNI (8 números y 1 letra mayúscula)-->
						<td>
							<input type="text" name="dnicliente" pattern="[0-9]{8}[A-Z]{1}" title="Debe poner 8 números y una letra en mayúscula" placeholder="DNI" required>
						</td>
					</tr>
				</table>
				<!--Enviamos también usuario y contraseña para reutilizarlos más adelante-->
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<button type="submit" title="Ingresar" name="Ingresar">Ingresar</button>
			</form>
			<?php
		}
		if($tipousu=="admin"){
			?>
			<h1>Gestión de administradores</h1>
			<!--CREAR ADMIN-->
			<form id="crearadmin" action="creaadmin.php" method="POST">
				<h2>Crear administrador</h2>
				<input type="text" name="nombreusu" placeholder="Nombre de usuario" required>
				<input type="password" name="passusu" placeholder="Contraseña" required>
				<input type="hidden" name="tipousu" value="admin">
				<!--Enviamos de nuevo las credenciales del admin-->
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<button type="submit">Crear administrador</button>
			</form>
			<!--LISTA ADMIN-->
			<?php
			$resultadoAdmins=$con->query("select idusu,usuario,clave,tipo from usuarios where tipo='admin'");
			echo'<div class="contenedor-tabla"><h3>Listado de administradores</h3><table id="tablaadmins">';
			echo'<tr><th>ID</th><th>Usuario</th><th>Clave</th><th>Tipo</th></tr>';
			while($fila=$resultadoAdmins->fetch_object()){
				echo'<tr>';
				echo'<td>'.$fila->idusu.'</td>';
				echo'<td>'.$fila->usuario.'</td>';
				echo'<td>'.$fila->clave.'</td>';
				echo'<td>'.$fila->tipo.'</td>';
				echo'</tr>';
			}
			echo'</table></div>';
			?>
			<!--EDITAR ADMIN-->
			<form id="editaradmin" action="editaadmin.php" method="POST">
				<h2>Editar administrador</h2>
				<p>Seleccione el ID del administrador y modifique los datos.</p>
				<?php $resAdmins=$con->query("select idusu from usuarios where tipo='admin'"); ?>
				<label>ID administrador:</label>
				<select name="idusu">
					<?php foreach($resAdmins as $row){ echo'<option value="'.$row["idusu"].'">'.$row["idusu"].'</option>'; } ?>
				</select>
				<input type="text" name="nuevo_usuario" placeholder="Nuevo nombre de usuario" required>
				<input type="password" name="nueva_clave" placeholder="Nueva contraseña" required>
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<button type="submit">Guardar cambios</button>
			</form>
			<!--BORRAR ADMIN-->
			<form id="borraadmin" action="borraadmin.php" method="POST">
				<h2>Borrar administrador</h2>
				<p>Seleccione el ID del administrador que desea borrar.</p>
				<?php $resAdminsBorra=$con->query("select idusu from usuarios where tipo='admin'"); ?>
				<label>ID administrador:</label>
				<select name="idusu">
					<?php foreach($resAdminsBorra as $row){ echo'<option value="'.$row["idusu"].'">'.$row["idusu"].'</option>'; } ?>
				</select>
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<button type="submit">Borrar administrador</button>
			</form>
			<h1>Gestión de clientes</h1>
			<!--CREAR CLIENTE-->
			<form id="creaclientes" action="creaclientes.php" method="POST">
				<h2>Crear cliente</h2>
				<p>Se creará el cliente y su usuario asociado.</p>
				<input type="text" name="dni" placeholder="DNI" pattern="[0-9]{8}[A-Z]{1}" title="Debe poner 8 números y una letra en mayúscula" required>
				<input type="text" name="nombre" placeholder="Nombre" required>
				<input type="text" name="apellidos" placeholder="Apellidos" required>
				<input type="text" name="user" placeholder="Nombre de usuario" required>
				<input type="password" name="pass" placeholder="Contraseña" required>
				<input type="hidden" name="admin_user" value="<?php echo $user; ?>">
				<input type="hidden" name="admin_pass" value="<?php echo $pass; ?>">
				<button type="submit">Crear cliente</button>
			</form>
			<!--LISTA CLIENTES-->
			<?php
			$resultadoClientes=$con->query("select c.dni,c.nombre,c.apellidos from clientes c");
			echo'<div class="contenedor-tabla"><h3>Listado de clientes</h3><table id="tablaclientes">';
			echo'<tr><th>DNI</th><th>Nombre</th><th>Apellidos</th></tr>';
			while($fila=$resultadoClientes->fetch_object()){
				echo'<tr>';
				echo'<td>'.$fila->dni.'</td>';
				echo'<td>'.$fila->nombre.'</td>';
				echo'<td>'.$fila->apellidos.'</td>';
				echo'</tr>';
			}
			echo'</table></div>';
			?>
			<!--EDITAR CLIENTE-->
			<form id="editarcliente" action="editacliente.php" method="POST">
				<h2>Editar cliente</h2>
				<p>Seleccione el DNI del cliente y modifique los datos.</p>
				<?php $resCli=$con->query("select dni from clientes"); ?>
				<label>DNI cliente:</label>
				<select name="dni">
					<?php foreach($resCli as $row){ echo'<option value="'.$row["dni"].'">'.$row["dni"].'</option>'; } ?>
				</select>
				<input type="text" name="nuevo_nombre" placeholder="Nuevo nombre" required>
				<input type="text" name="nuevos_apellidos" placeholder="Nuevos apellidos" required>
				<input type="text" name="nuevo_usuario" placeholder="Nuevo nombre de usuario (opcional)">
				<input type="password" name="nueva_clave" placeholder="Nueva contraseña (opcional)">
				<input type="hidden" name="admin_user" value="<?php echo $user; ?>">
				<input type="hidden" name="admin_pass" value="<?php echo $pass; ?>">
				<button type="submit">Guardar cambios</button>
			</form>
			<!--BORRAR CLIENTE-->
			<form id="borracliente" action="borraclientes.php" method="POST">
				<h2>Borrar cliente</h2>
				<p>Seleccione el DNI del cliente que desea borrar.</p>
				<?php $resCliBorra=$con->query("select dni from clientes"); ?>
				<select name="dni">
					<?php foreach($resCliBorra as $row){ echo'<option value="'.$row["dni"].'">'.$row["dni"].'</option>'; } ?>
				</select>
				<input type="hidden" name="admin_user" value="<?php echo $user; ?>">
				<input type="hidden" name="admin_pass" value="<?php echo $pass; ?>">
				<button type="submit">Borrar cliente</button>
			</form>
			<?php
		}
	} 
	?>
</body>
</html>
