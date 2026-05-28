<?php

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// Conexión
include("includes/conexion.php");

// Header y navbar
include("includes/header.php");
include("includes/navbar.php");

// Obtener ID URL
$id =
$_GET['id'];

// Buscar producto
$sql =
"SELECT * FROM productos
WHERE id = '$id'";

$resultado =
mysqli_query(
    $conexion,
    $sql
);

// Obtener fila
$producto =
mysqli_fetch_assoc(
    $resultado
);
?>

<section class="detalle">

    <!-- Imagen -->
    <div class="detalle-img">

        <img
        src="img/<?php
        echo $producto['imagen'];
        ?>"
        alt="">

    </div>

    <!-- Información -->
    <div class="detalle-info">

        <!-- Nombre -->
        <h1>

            <?php
            echo $producto['nombre'];
            ?>

        </h1>

        <!-- Descripción -->
        <p>

            <?php
            echo $producto['descripcion'];
            ?>

        </p>

        <!-- Precio -->
        <h2>

            $
            <?php
            echo $producto['precio'];
            ?>

        </h2>

        <!-- Stock -->
        <small>

            Stock:
            <?php
            echo $producto['stock'];
            ?>

        </small>

        <br><br>

        <!-- Botón contacto -->

<a
href="contacto.php?id=<?php
echo $producto['id'];
?>"
class="btn">

    Contactar

</a>

    </div>

</section>

<?php
include("includes/footer.php");
?>