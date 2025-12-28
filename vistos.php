<?php
// Mensaje general (errores o avisos)
$mensaje="";
//Array donde guardaremos todos los IDs de pelis vistos por el cliente
$ids=[];
//$exists nos dice si el cliente existe en la tabla clientes
$exists=false;
//$dniOk nos dice si el DNI que han metido cuadra con el usuario
$dniOk=false;
$user="";
$pass="";
$dnicliente="";
if($_POST){
	//Datos que llegan del formulario anterior
	$user=isset($_POST["user"])?$_POST["user"]:"";
	$pass=isset($_POST["pass"])?$_POST["pass"]:"";
	$dnicliente=isset($_POST["dnicliente"])?$_POST["dnicliente"]:"";
	$dnicliente=trim($dnicliente);
	if($dnicliente==""){
		$mensaje="No has indicado ningún DNI.";
	}else{
		//Conexión a la base de datos
		require_once __DIR__ . '/config/db.php';
//Comprobamos que el usuario existe y sacamos su DNI real
		$sqlUsu="select dnicli from usuarios where usuario='".$user."' limit 1";
		$resUsu=$con->query($sqlUsu);
		if(!$resUsu||$resUsu->num_rows==0){
			$mensaje="Usuario no encontrado.";
		}else{
			$fUsu=$resUsu->fetch_assoc();
			$dniReal=trim($fUsu["dnicli"]??"");
			//Comparamos el DNI que ha escrito con el que tiene ese usuario
			if(strtoupper($dnicliente)!=strtoupper($dniReal)){
				$mensaje="El DNI introducido no coincide con el DNI asociado a tu usuario.";
				echo '<form action="comprueba.php" method="POST" id="loginform">
							<input type="hidden" name="user" value="'.$user.'">
							<input type="hidden" name="pass" value="'.$pass.'">
							<button type="submit">Volver</button>
						</form>';
			}else{
				//El DNI es correcto para ese usuario
				$dniOk=true;
				//Miramos si el cliente existe en la tabla clientes
				$sqlCli="select dni from clientes where upper(trim(dni))=upper('".$dnicliente."') limit 1";
				$resCli=$con->query($sqlCli);
				if($resCli&&$resCli->num_rows>0){
					$exists=true;
					//Sacamos las pelis asociadas al cliente
					$sqlPelis="select id_peli from pelis where upper(trim(dni_usu))=upper('".$dnicliente."')";
					$resPelis=$con->query($sqlPelis);
					//Los IDs pueden venir separados por comas, los troceamos
					while($fila=$resPelis->fetch_assoc()){
						$trozos=preg_split("/\s*,\s*/",(string)$fila["id_peli"]);
						foreach($trozos as $t){
							if($t==="") continue;
							if(ctype_digit($t)) $ids[]=(int)$t;
						}
					}
					//Quitamos duplicados por si acaso
					$ids=array_values(array_unique($ids));
				}else{
					//El usuario tiene DNI válido, pero todavía no existe como cliente
					$exists=false;
				}
			}
		}
		$con->close();
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="stylesheet" href="css/user.css" />
	<title>📼 VHS CORE</title>
</head>
<body>
	<?php
	//Si hay mensaje de error o aviso, lo mostramos
	if($mensaje!=""){
		echo"<h2 style='text-align:center;'>".$mensaje."</h2>";
	}
	//Solo mostramos contenido especial si el DNI cuadra con el usuario
	if($dniOk&&$exists){
		//CASO 1: El cliente existe, mostramos sus pelis vistas =========
		?>
		<header>
			<h1>📼 VHS CORE</h1>
		</header>
		<!--Botón para salir al index-->
		<form name="form1" method="post" action="index.php">
			<label class="logoutLblPos">
				<input name="submit2" type="submit" id="submit2" value="Salir">
			</label>
		</form>
		<nav id="nav-principal">
			<form action="catalogo.php" method="POST">
				<input type="hidden" name="user" value="<?php echo $user;?>">
				<input type="hidden" name="pass" value="<?php echo $pass;?>">
				<input type="hidden" name="dnicliente" value="<?php echo $dnicliente;?>">
				<button type="submit">CATÁLOGO</button>
			</form>
			<form action="vistos.php" method="POST">
				<input type="hidden" name="user" value="<?php echo $user;?>">
				<input type="hidden" name="pass" value="<?php echo $pass;?>">
				<input type="hidden" name="dnicliente" value="<?php echo $dnicliente;?>">
				<button type="submit" class="activo">YA VISTAS</button>
			</form>
		</nav>
		<style>
			#nav-principal {
				display: flex;
				justify-content: center;
				background: #12151b;
				padding: 8px;
				border-bottom: 1px solid #222;
			}
			#nav-principal form {
				margin: 0 8px;
			}
				#nav-principal button {
				padding: 6px 14px;
				background: #191c22;
				border: 1px solid #333;
				border-radius: 4px;
				color: #eee;
				font-size: 14px;
				cursor: pointer;
			}
			#nav-principal button:hover {
				background: #232731;
			}
				#nav-principal button.activo {
				background: #68a3ff;
				color: #0f1115;
				border-color: #68a3ff;
			}
			</style>
		<main>
			<section class="grid" id="grid"></section>
		</main>
		<script>
			//Clave de la API de TMDb (con esto podemos hacer peticiones a la web de pelis)
			const API_KEY =;
			//URL base para construir la ruta de los pósters
			const IMG_BASE="https://image.tmdb.org/t/p/w500";
			//Array con los IDs de las pelis que el cliente tiene registradas como vistas
			//Esto viene desde PHP convertido a JSON
			const IDS_CLIENTE = <?= json_encode($ids, JSON_UNESCAPED_UNICODE) ?>;
			function mostrarpeliculas(movies){
				const grid=document.getElementById("grid");
				//Limpiamos el contenido anterior
				grid.innerHTML="";
				//Recorremos el array de películas y creamos una tarjeta para cada una
				movies.forEach(m=>{
					const div=document.createElement("article");
					div.className="card";
					//Si hay póster, construimos la URL. Si no, dejamos vacío.
					const poster=m.poster_path ? IMG_BASE+m.poster_path : "";
					div.id=m.id;
					div.innerHTML=`
						<div class="poster" style="background-image:url('${poster}')"></div>
						<div class="content">
							<div class="title">${m.title}</div>
							<div class="meta">
								Año: ${(m.release_date || "").slice(0,4) || "—"} · ★ ${m.vote_average.toFixed(1)}
							</div>
							<div class="overview">
								${m.overview ? m.overview.slice(0,120)+"…" : "Sin descripción"}
							</div>
						</div>
					`;
					grid.appendChild(div);
				});
			}
			async function cargarPeliculasPorIds(ids){
				//Si el cliente no tiene pelis almacenadas, mostramos el grid vacío
				if(!ids||ids.length===0){
					mostrarpeliculas([]);
					return;
				}
				//Construye la URL de la API para una peli concreta
				const url=id=>`https://api.themoviedb.org/3/movie/${id}?api_key=${API_KEY}&language=es-ES`;
				//Promise.all lanza todas las peticiones a la vez y espera a que terminen
				const movies=await Promise.all(
					ids.map(async id=>{
						try{
							const r=await fetch(url(id));
							//Si responde bien (código 200), devolvemos el JSON de la peli
							if(r.ok){
								return await r.json();
							}else{
								//Si TMDb devuelve error ignoramos esa peli
								return null;
							}
						}catch(e){
							//Si hay algún problema de red, también ignoramos esa peli
							return null;
						}
					})
				);
				//Filtramos las que han fallado (null) y mostramos solo las válidas
				mostrarpeliculas(movies.filter(Boolean));
			}
			document.addEventListener("DOMContentLoaded",()=>{
				cargarPeliculasPorIds(IDS_CLIENTE);
			});
		</script>
	<?php
	}
	//CASO 2: DNI correcto pero todavía no existe como cliente
	elseif($dniOk&&!$exists){
		?>
		<h1>Formulario para nuevos clientes</h1>
		<p>Tu usuario es válido, pero aún no estás dado de alta como cliente. Completa tus datos:</p>
		<form id="creaclientes" action="creaclientes.php" method="POST">
			<input type="hidden" name="dni" value="<?php echo $dnicliente;?>"/>
			<input type="text" name="nombre" placeholder="Nombre" required />
			<input type="text" name="apellidos" placeholder="Apellidos" required/>
			<input type="hidden" name="user" value="<?php echo $user;?>"/>
			<input type="hidden" name="pass" value="<?php echo $pass;?>"/>
			<button type="submit">Crear cliente</button>
		</form>
	<?php
	}
	//Si $dniOk es false, solo dejamos el mensaje y los botones de salir/volver
	?>
	<footer style="text-align:center; padding:12px; font-size:13px; color:#aaa">
		Datos de <a href="https://www.themoviedb.org/" target="_blank">TMDb</a>. Proyecto académico.
	</footer>
</body>
</html>



 
