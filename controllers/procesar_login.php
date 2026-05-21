<?php

session_start();

include("../config/conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE correo='$correo'";

$resultado = mysqli_query($conn, $sql);

if(mysqli_num_rows($resultado) > 0){

    $usuario = mysqli_fetch_assoc($resultado);

    if(password_verify($password, $usuario['password'])){

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];

        header("Location: ../views/dashboard/dashboard.php");

    }else{

        echo "Contraseña incorrecta";
    }

}else{

    echo "Usuario no encontrado";
}

?>