<?php
// Iniciar sesión
session_start();

// Seguridad admin
if(
    !isset($_SESSION['rol']) ||
    $_SESSION['rol']!='admin'
){
    header("Location: ../index.php");
    exit();
}

// BD
include("../includes/conexion.php");

// ID desde URL
$id =
$_GET['id'];

// Eliminar producto
$sql =
"DELETE FROM productos
WHERE id='$id'";

mysqli_query(
    $conexion,
    $sql
);

// Regresar
header(
    "Location: productos.php"
);
?>