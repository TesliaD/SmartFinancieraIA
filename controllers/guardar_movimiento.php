<?php

session_start();

include("../config/conexion.php");

$usuario_id = $_SESSION['usuario_id'];

$tipo = $_POST['tipo'];
$categoria = $_POST['categoria'];
$descripcion = $_POST['descripcion'];
$monto = $_POST['monto'];
$fecha = $_POST['fecha'];

$sql = "INSERT INTO movimientos
(usuario_id, tipo, categoria, descripcion, monto, fecha)

VALUES
('$usuario_id', '$tipo', '$categoria', '$descripcion', '$monto', '$fecha')";

if(mysqli_query($conn, $sql)){

    header("Location: ../views/movimientos/listar.php");

}else{

    echo "Error al guardar movimiento";
}

?>