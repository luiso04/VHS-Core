<!DOCTYPE HTML>
<html lang="es-ES">
<head>
  <meta charset="UTF-8">
  <title>📼 VHS CORE</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Overpass&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div id="contenedor">
    <div id="central">
      <div id="login">
        <div class="titulo">Bienvenido</div>
        <!--Formulario de inicio de sesión-->
        <form id="loginform" action="comprueba.php" method="POST">
          <input type="text" name="user" placeholder="Usuario" required>
          <input type="password" name="pass" placeholder="Contraseña" required>
          <button type="submit" title="Ingresar" name="Ingresar">Login</button>
        </form>
        <!--Registro de nuevos usuarios-->
        <div id="registro">
          <p>¿No tienes cuenta?</p>
          <form action="nuevousuario.php" method="POST">
            <input type="text" name="user" placeholder="Usuario" required>
            <input type="password" name="pass" placeholder="Contraseña" required>
            <input type="text" pattern="[0-9]{8}[A-Z]{1}" title="Debe poner 8 números y una letra en mayúscula" name="dni" placeholder="DNI" required>
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellidos" placeholder="Apellido" required>
            <button type="submit" class="btn-secundario">Crear Usuario</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>