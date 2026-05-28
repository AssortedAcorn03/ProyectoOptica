<?php
// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// Iniciar sesión
session_start();

// Proteger ruta admin
if(
    !isset($_SESSION['rol']) ||
    $_SESSION['rol']!='admin'
){
    header("Location: ../index.php");
    exit();
}

// Conexión BD
include("../includes/conexion.php");

// Obtener ID desde URL
$id = $_GET['id'];

// Buscar producto actual
$sql =
"SELECT * FROM productos
WHERE id='$id'";

$resultado =
mysqli_query(
    $conexion,
    $sql
);

$producto =
mysqli_fetch_assoc(
    $resultado
);

// Guardar cambios
if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre =
    $_POST['nombre'];

    $descripcion =
    $_POST['descripcion'];

    $precio =
    $_POST['precio'];

    $stock =
    $_POST['stock'];

    $imagen =
    $_POST['imagen'];

    $sql =
    "UPDATE productos
    SET
    nombre='$nombre',
    descripcion='$descripcion',
    precio='$precio',
    stock='$stock',
    imagen='$imagen'
    WHERE id='$id'";

    mysqli_query(
        $conexion,
        $sql
    );

    // Regresar listado
    header(
        "Location: productos.php"
    );
}

include("../includes/header.php");
?>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>Admin</h2>

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="productos.php">
            Productos
        </a>

    </aside>

    <main class="contenido">

        <h1>
            Editar Producto
        </h1>

        <!-- Form precargado -->
        <form
        class="form-admin"
        method="POST">

            <input
            type="text"
            name="nombre"
            value="<?php echo $producto['nombre']; ?>"
            required>

            <textarea
            name="descripcion"><?php
            echo $producto['descripcion'];
            ?></textarea>

            <input
            type="number"
            step="0.01"
            name="precio"
            value="<?php echo $producto['precio']; ?>"
            required>

            <input
            type="number"
            name="stock"
            value="<?php echo $producto['stock']; ?>">

            <input
            type="text"
            name="imagen"
            value="<?php echo $producto['imagen']; ?>">

            <button type="submit">
                Actualizar
            </button>

        </form>

    </main>

</div>