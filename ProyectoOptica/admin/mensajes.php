<?php

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// Sesión
session_start();

// Seguridad admin
if(
    !isset($_SESSION['rol']) ||
    $_SESSION['rol']!='admin'
){
    header("Location: ../index.php");
    exit();
}

// Conexión
include("../includes/conexion.php");

// Header
include("../includes/header.php");

// Consulta mensajes + producto
$sql =
"SELECT mensajes.*,
productos.nombre
AS producto
FROM mensajes
LEFT JOIN productos
ON mensajes.producto_id =
productos.id
ORDER BY fecha DESC";

$resultado =
mysqli_query(
    $conexion,
    $sql
);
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
            Mensajes
        </h1>

        <table>

            <tr>

                <th>Cliente</th>

                <th>Correo</th>

                <th>Teléfono</th>

                <th>Mensaje</th>

                <th>Producto</th>

                <th>Fecha</th>

            </tr>

            <?php
            while(
                $fila =
                mysqli_fetch_assoc(
                    $resultado
                )
            ){
            ?>

            <tr>

                <td>
                    <?php
                    echo $fila['nombre'];
                    ?>
                </td>

                <td>
                    <?php
                    echo $fila['correo'];
                    ?>
                </td>

                <td>
                    <?php
                    echo $fila['telefono'];
                    ?>
                </td>

                <td>
                    <?php
                    echo $fila['mensaje'];
                    ?>
                </td>

                <td>
                    <?php
                    echo $fila['producto'];
                    ?>
                </td>

                <td>
                    <?php
                    echo $fila['fecha'];
                    ?>
                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </main>

</div>

<?php
include("../includes/footer.php");
?>