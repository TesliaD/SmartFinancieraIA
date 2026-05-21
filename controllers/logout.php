<?php

session_start();


// ELIMINAR VARIABLES DE SESIÓN
session_unset();


// DESTRUIR SESIÓN
session_destroy();


// REDIRECCIONAR AL LOGIN
header("Location: ../views/auth/login.php");

exit;

?>