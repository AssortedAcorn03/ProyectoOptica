<?php

// Mostrar errores PHP (desarrollo)
error_reporting(E_ALL);
ini_set('display_errors',1);

// Iniciar sesión
session_start();

// ===== SEGURIDAD ADMIN =====
// Si no es admin regresar al inicio
if(
    !isset($_SESSION['rol']) ||
    $_SESSION['rol'] != 'admin'
){
    header("Location: ../index.php");
    exit();
}

// ===== CONEXIÓN BD =====
include("../includes/conexion.php");

// ===== CONSULTA =====
// Obtener todos los productos
$sql =
"SELECT * FROM productos";

$resultado =
mysqli_query(
    $conexion,
    $sql
);

// Header global
include("../includes/header.php");
?>

<div class="dashboard">

    <!-- ===== SIDEBAR ===== -->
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

        <a href="../logout.php">
            Salir
        </a>

    </aside>

    <!-- ===== CONTENIDO ===== -->
    <main class="contenido">

        <h1>
            Productos
        </h1>

        <!-- Botón agregar -->
        <a
        class="btn-agregar"
        href="agregar_producto.php">

            + Agregar Producto

        </a>

        <!-- ===== TABLA ===== -->
        <table>

            <!-- Encabezados -->
            <tr>

                <th>ID</th>

                <th>Nombre</th>

                <th>Precio</th>

                <th>Stock</th>

                <th>Acciones</th>

            </tr>

            <?php
            // Recorrer productos
            while(
                $fila =
                mysqli_fetch_assoc(
                    $resultado
                )
            ){
            ?>

            <tr>

                <!-- ID -->
                <td>
                    <?php
                    echo $fila['id'];
                    ?>
                </td>

                <!-- Nombre -->
                <td>
                    <?php
                    echo $fila['nombre'];
                    ?>
                </td>

                <!-- Precio -->
                <td>

                    $

                    <?php
                    echo $fila['precio'];
                    ?>

                </td>

                <!-- Stock -->
                <td>

                    <?php
                    echo $fila['stock'];
                    ?>

                </td>

                <!-- Acciones CRUD -->
                <td>

                    <!-- Editar -->
                    <a
                    class="editar"
                    href="editar_producto.php?id=<?php
                    echo $fila['id'];
                    ?>">

                        Editar

                    </a>

                    |

                    <!-- Eliminar -->
                    <a
                    class="eliminar"
                    onclick="
                    return confirm(
                    '¿Eliminar producto?'
                    )"
                    href="eliminar_producto.php?id=<?php
                    echo $fila['id'];
                    ?>">

                        Eliminar

                    </a>

                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </main>

</div>

<?php
// Footer global
include("../includes/footer.php");
?>