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

// ===== HEADER =====
include("../includes/header.php");

// =====================
// KPIs
// =====================

// Productos
$sqlProductos =
"SELECT COUNT(*) AS total
FROM productos";

$resProductos =
mysqli_query(
    $conexion,
    $sqlProductos
);

$productos =
mysqli_fetch_assoc(
    $resProductos
);

// Mensajes
$sqlMensajes =
"SELECT COUNT(*) AS total
FROM mensajes";

$resMensajes =
mysqli_query(
    $conexion,
    $sqlMensajes
);

$mensajes =
mysqli_fetch_assoc(
    $resMensajes
);

// Usuarios
$sqlUsuarios =
"SELECT COUNT(*) AS total
FROM usuarios";

$resUsuarios =
mysqli_query(
    $conexion,
    $sqlUsuarios
);

$usuarios =
mysqli_fetch_assoc(
    $resUsuarios
);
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
            Panel Administrador
        </h1>

        <p>

            Bienvenido,

            <strong>
                <?php
                echo $_SESSION['usuario'];
                ?>
            </strong>

        </p>

        <!-- KPIs -->
        <div class="cards-dashboard">

            <!-- Productos -->
            <div class="card-kpi">

                <h3>
                    Productos
                </h3>

                <h2>

                    <?php
                    echo
                    $productos['total'];
                    ?>

                </h2>

            </div>

            <!-- Mensajes -->
            <div class="card-kpi">

                <h3>
                    Mensajes
                </h3>

                <h2>

                    <?php
                    echo
                    $mensajes['total'];
                    ?>

                </h2>

            </div>

            <!-- Usuarios -->
            <div class="card-kpi">

                <h3>
                    Usuarios
                </h3>

                <h2>

                    <?php
                    echo
                    $usuarios['total'];
                    ?>

                </h2>

            </div>

        </div>

    </main>

</div>

<?php
include("../includes/footer.php");
?>