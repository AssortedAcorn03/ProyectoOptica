<?php

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// ===== CONEXIÓN =====
include("includes/conexion.php");

// ===== HEADER Y NAVBAR =====
include("includes/header.php");
include("includes/navbar.php");

// =========================
// BUSCADOR + FILTRO
// =========================

// Buscar texto
$buscar =
$_GET['buscar'] ?? '';

// Categoría
$categoria =
$_GET['categoria'] ?? '';

// Consulta base
$sql =
"SELECT * FROM productos
WHERE nombre
LIKE '%$buscar%'";

// Filtrar categoría
if(
    $categoria != ''
){

    $sql .=
    " AND categoria_id =
    '$categoria'";
}

// Ejecutar
$resultado =
mysqli_query(
    $conexion,
    $sql
);
?>

<!-- =====================
     CATÁLOGO
===================== -->

<section class="catalogo">

    <h2>
        Nuestro Catálogo
    </h2>

    <!-- =====================
         BUSCADOR
    ===================== -->

    <form
    method="GET"
    class="buscador">

        <!-- Buscar -->
        <input
        type="text"
        name="buscar"
        placeholder="Buscar lentes..."
        value="<?php
        echo $buscar;
        ?>">

        <!-- Categoría -->
        <select
        name="categoria">

            <option value="">
                Todas
            </option>

            <option
            value="1"
            <?php
            if($categoria=='1'){
                echo 'selected';
            }
            ?>>
                Armazones
            </option>

            <option
            value="2"
            <?php
            if($categoria=='2'){
                echo 'selected';
            }
            ?>>
                Lentes de Sol
            </option>

        </select>

        <!-- Botón -->
        <button type="submit">

            Filtrar

        </button>

    </form>

    <!-- =====================
         PRODUCTOS
    ===================== -->

    <div class="catalogo-container">

        <?php
        // Recorrer productos
        while(
            $fila =
            mysqli_fetch_assoc(
                $resultado
            )
        ){
        ?>

        <!-- CARD -->
        <div class="producto">

            <!-- Imagen -->
            <img
            src="img/<?php
            echo $fila['imagen'];
            ?>"
            alt="<?php
            echo $fila['nombre'];
            ?>">

            <!-- Nombre -->
            <h3>

                <?php
                echo $fila['nombre'];
                ?>

            </h3>

            <!-- Descripción -->
            <p>

                <?php
                echo $fila['descripcion'];
                ?>

            </p>

            <!-- Precio -->
            <h4>

                $
                <?php
                echo $fila['precio'];
                ?>

            </h4>

            <!-- Stock -->
            <small>

                Stock:
                <?php
                echo $fila['stock'];
                ?>

            </small>

            <br><br>

            <!-- Botón detalle -->
            <a
            href="detalle_producto.php?id=<?php
            echo $fila['id'];
            ?>"
            class="btn-card">

                Ver más

            </a>

        </div>

        <?php
        }
        ?>

    </div>

</section>

<?php
include("includes/footer.php");
?>