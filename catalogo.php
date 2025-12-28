<!DOCTYPE html>
<?php
//Datos que vienen del formulario anterior
$user=isset($_POST["user"])?$_POST["user"]:"";
$pass=isset($_POST["pass"])?$_POST["pass"]:"";
$dnicliente=isset($_POST["dnicliente"])?$_POST["dnicliente"]:"";
?>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>📼 VHS CORE</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/user.css">
</head>
<body>
	<header>
		<h1>📼 VHS CORE</h1>
		<!--Botón para salir-->
	<form name="form1" method="post" action="index.php">
		<label class="logoutLblPos">
			<input name="submit2" type="submit" id="submit2" value="Salir">
		</label>
	</form>
		<!--Barra de búsqueda de películas-->
		<form class="searchbar" id="form">
			<input id="q" type="search" placeholder="Buscar película…" />
			<button type="submit">Buscar</button>
		</form>
	</header>
	<main>
		<!--Menú de navegación cliente-->
		<nav id="nav-principal">
			<form action="catalogo.php" method="POST">
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<input type="hidden" name="dnicliente" value="<?php echo $dnicliente; ?>">
				<button type="submit" class="activo">CATÁLOGO</button>
			</form>
			<form action="vistos.php" method="POST">
				<input type="hidden" name="user" value="<?php echo $user; ?>">
				<input type="hidden" name="pass" value="<?php echo $pass; ?>">
				<input type="hidden" name="dnicliente" value="<?php echo $dnicliente; ?>">
				<button type="submit">YA VISTAS</button>
			</form>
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
		</nav>
		<section class="grid" id="grid"></section>
	</main>
	<footer style="text-align:center; padding:12px; font-size:13px; color:#aaa">
		Datos de <a href="https://www.themoviedb.org/" target="_blank">TMDb</a>. Proyecto académico.
	</footer>
	<script>
		//Clave de la API
		//URL para las peticiones de datos
		const BASE_URL="https://api.themoviedb.org/3";
		//URL para los pósters
		const IMG_BASE="https://image.tmdb.org/t/p/w500";
		const LANG="es-ES";
		//Devuelve un array con las películas
		async function fetchMovies(url){
			const res=await fetch(url);
			const data=await res.json();
			return data.results||[];
		}
		//Recibe un array de películas y lo en tarjetas.
		function mostrarpeliculas(movies){
			const grid=document.getElementById("grid");
			grid.innerHTML="";
			movies.forEach(m=>{
				const div=document.createElement("article");
				div.className="card";
				//Si hay póster hacemos cada tarjeta con cada película. Si no, lo ignora.
				const poster=m.poster_path ? IMG_BASE+m.poster_path : "";
				div.id=m.id;
				div.innerHTML=`
					<div class="poster" style="background-image:url('${poster}')"></div>
					<div class="content">
						<div class="title">${m.title}</div>
						<div class="meta">
							Año: ${(m.release_date||"").slice(0,4)||"—"} · ★ ${m.vote_average.toFixed(1)}
						</div>
						<div class="overview">
							${m.overview ? m.overview.slice(0,120)+"…" : "Sin descripción"}
						</div>
						<div class="actions">
							<button type="button" class="btn-add" data-id="${m.id}">
								Añadir
							</button>
						</div>
					</div>
				`;
				grid.appendChild(div);
			});
		}
    //Cuando pulsamos el botón añadir que tiene cada tarjeta, mandamos el ID de la película a la tabla pelis de la base de de datos
		document.addEventListener("click",async e=>{
			if(e.target.matches(".btn-add")){
				const idPeli=e.target.dataset.id;
				const dni=<?= json_encode($dnicliente) ?>;
				const formData=new FormData();
				formData.append("dni",dni);
				formData.append("id_peli",idPeli);
				const r=await fetch("insertapeli.php",{
					method:"POST",
					body:formData
				});
				const t=await r.text();
				console.log("Respuesta del servidor:",t);
			}
		});
		//Carga la lista de películas populares de TMDb
		async function loadPopular(){
			const url=`${BASE_URL}/movie/popular?api_key=${API_KEY}&language=${LANG}`;
			const movies=await fetchMovies(url);
			mostrarpeliculas(movies);
		}
		//Buscador de títulos
		document.getElementById("form").addEventListener("submit",async e=>{
			e.preventDefault();
			const q=document.getElementById("q").value.trim();
			if(!q){
				//Si la búsqueda está vacía, volvemos a las populares
				return loadPopular();
			}
			const url=`${BASE_URL}/search/movie?api_key=${API_KEY}&language=${LANG}&query=${encodeURIComponent(q)}`;
			const movies=await fetchMovies(url);
			mostrarpeliculas(movies);
		});
		//Al cargar la página por primera vez, mostramos las pelis populares
		loadPopular();
	</script>
</body>
</html>
