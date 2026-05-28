<?php

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// ===== SESIÓN =====
session_start();

// ===== SEGURIDAD =====
if(
    !isset($_SESSION['rol']) ||
    $_SESSION['rol'] != 'admin'
){
    header("Location: ../index.php");
    exit();
}

// ===== CONEXIÓN =====
include("../includes/conexion.php");

// ===== GUARDAR PRODUCTO =====
if(
    $_SERVER["REQUEST_METHOD"] == "POST"
){

    $nombre =
    $_POST['nombre'];

    $descripcion =
    $_POST['descripcion'];

    $precio =
    $_POST['precio'];

    $stock =
    $_POST['stock'];

    $categoria =
    $_POST['categoria'];

    // Imagen
    $imagen =
    $_FILES['imagen']['name'];

    $tmp =
    $_FILES['imagen']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../img/".$imagen
    );

    // Insert producto
    $sql =
    "INSERT INTO productos
    (
        nombre,
        descripcion,
        precio,
        stock,
        imagen,
        categoria_id
    )
    VALUES
    (
        '$nombre',
        '$descripcion',
        '$precio',
        '$stock',
        '$imagen',
        '$categoria'
    )";

    mysqli_query(
        $conexion,
        $sql
    );

    header(
        "Location: productos.php"
    );

    exit();
}

// ===== CARGAR CATEGORÍAS =====
$sqlCategorias =
"SELECT * FROM categorias";

$resCategorias =
mysqli_query(
    $conexion,
    $sqlCategorias
);

// ===== HEADER =====
include("../includes/header.php");
?>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2>
            Admin
        </h2>

        <a href="dashboard.php">
            Dashboard
        </a>

        <a href="productos.php">
            Productos
        </a>

        <a href="mensajes.php">
            Mensajes
        </a>

        <a href="../logout.php">
            Salir
        </a>

    </aside>

    <!-- Contenido -->
    <main class="contenido">

        <h1>
            Agregar Producto
        </h1>

        <form
        class="form-admin"
        method="POST"
        enctype="multipart/form-data">

            <!-- Nombre -->
            <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required>

            <!-- Descripción -->
            <textarea
            name="descripcion"
            placeholder="Descripción">
            </textarea>

            <!-- Precio -->
            <input
            type="number"
            step="0.01"
            name="precio"
            placeholder="Precio"
            required>

            <!-- Stock -->
            <input
            type="number"
            name="stock"
            placeholder="Stock">

            <!-- Imagen -->
            <input
            type="file"
            name="imagen"
            required>

            <!-- Categoría -->
            <select
            name="categoria"
            required>

                <option value="">
                    Selecciona categoría
                </option>

                <?php
                while(
                    $cat =
                    mysqli_fetch_assoc(
                        $resCategorias
                    )
                ){
                ?>

                    <option
                    value="<?php
                    echo $cat['id'];
                    ?>">

                        <?php
                        echo $cat['nombre'];
                        ?>

                    </option>

                <?php
                }
                ?>

            </select>

            <!-- Guardar -->
            <button type="submit">
                Guardar
            </button>

        </form>

    </main>

</div>

<?php
include("../includes/footer.php");
?>