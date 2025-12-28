<!DOCTYPE html>
<html lang="es">
<head>
    <title>📼 VHS CORE</title>
    <meta charset="utf-8">
    <meta name="description">
    <link rel="stylesheet" href="css/user.css">
    <link rel="shortcut icon" href="/favicon.ico">
    <HEADER>
        <h1>📼 VHS CORE</h1>
    </HEADER>
</head>
<body>
    <form name="form1" method="post" action="index.php">
        <label class="logoutLblPos">
            <input name="submit2" type="submit" id="submit2" value="Salir">
        </label>
    </form>
</body>
</html>
<?php
// Conexión a la base de datos
require_once __DIR__ . '/config/db.php';
//Recibir datos del formulario
$user=trim($_POST["user"] ?? "");
$pass=trim($_POST["pass"] ?? "");
$dni=trim($_POST["dni"] ?? "");
$nombre=trim($_POST["nombre"] ?? "");
$apellidos=trim($_POST["apellidos"] ?? "");
//Comprobamos si el nombre de usuario ya existe
    $stmt=$con->prepare("SELECT 1 FROM usuarios WHERE usuario=? LIMIT 1");
    $stmt->bind_param("s",$user);
    $stmt->execute();
    $res=$stmt->get_result();
    if($res->num_rows>0){
        echo "<h2 style='color:red;text-align:center;'>El nombre de usuario ya existe.</h2>";
        exit;
    }
    $stmt->close();
//Comprobamos si el DNI ya está asociado a algún usuario
    $stmt=$con->prepare("SELECT 1 FROM usuarios WHERE dnicli=? LIMIT 1");
    $stmt->bind_param("s",$dni);
    $stmt->execute();
    $res=$stmt->get_result();
    if($res->num_rows>0){
        echo "<h2 style='color:red;text-align:center;'>El DNI ya está registrado en usuarios.</h2>";
        exit;
    }
    $stmt->close();
// Comprobamos si el DNI ya existe como cliente
    $stmt=$con->prepare("SELECT 1 FROM clientes WHERE dni=? LIMIT 1");
    $stmt->bind_param("s",$dni);
    $stmt->execute();
    $res=$stmt->get_result();
    if($res->num_rows>0){
        echo "<h2 style='color:red;text-align:center;'>El DNI ya está registrado como cliente.</h2>";
        exit;
    }
    $stmt->close();
//Insertamos los datos del cliente en la tabla clientes
    $stmt=$con->prepare("INSERT INTO clientes(dni,nombre,apellidos) VALUES (?,?,?)");
    $stmt->bind_param("sss",$dni,$nombre,$apellidos);
    $stmt->execute();
    $stmt->close();
//Insertamos el nuevo usuario como cliente
    $stmt=$con->prepare("INSERT INTO usuarios(`usuario`,`clave`,`tipo`,`dnicli`) VALUES (?,?, 'cliente', ?)");
    $stmt->bind_param("sss",$user,$pass,$dni);
    $stmt->execute();
    $stmt->close();
//Creamos entrada inicial en pelis para el cliente
    $stmt=$con->prepare("INSERT INTO pelis(dni_usu,id_peli) VALUES (?, '')");
    $stmt->bind_param("s",$dni);
    $stmt->execute();
    $stmt->close();
//Mensaje de éxito y enlace de vuelta
echo "<h2 style='color:green;text-align:center;'>Usuario creado con éxito.</h2>";
echo '<div style="text-align:center;margin-top:20px;"><a href="index.php">Volver al login</a></div>';
?>