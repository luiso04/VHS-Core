<?php
require_once __DIR__ . '/config/db.php';
$dni=trim($_POST["dni"] ?? "");
$id=trim($_POST["id_peli"] ?? "");
//Validamos datos básicos
if($dni==="" || $id==="" || !ctype_digit($id)){
    echo "ERROR: datos inválidos";
    exit;
}
//Obtenemos las pelis actuales del usuario
$stmt=$con->prepare("SELECT id_peli FROM pelis WHERE dni_usu=?");
$stmt->bind_param("s",$dni);
$stmt->execute();
$res=$stmt->get_result();
$row=$res->fetch_assoc();
$stmt->close();
if($row){
    $actual=$row["id_peli"] ?? "";
    //Pasamos lo que haya a array limpio de números
    $lista=array_filter(
        explode(",",$actual),
        fn($v)=>ctype_digit($v)
    );
    $lista=array_unique($lista);
    //Si el ID no está, lo añadimos
    if(!in_array($id,$lista)){
        $lista[]=$id;
    }
    //Volver a formato ",1,2,3,"
    $nuevo=",".implode(",",$lista).",";
    //UPDATE de la fila existente
    $stmt=$con->prepare("UPDATE pelis SET id_peli=? WHERE dni_usu=?");
    $stmt->bind_param("ss",$nuevo,$dni);
    $stmt->execute();
    $stmt->close();
}else{
    //Primera peli del usuario: insertamos fila nueva
    $nuevo=",".$id.",";
    $stmt=$con->prepare("INSERT INTO pelis (dni_usu,id_peli) VALUES (?,?)");
    $stmt->bind_param("ss",$dni,$nuevo);
    $stmt->execute();
    $stmt->close();
}
echo "OK";