<?php

// Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors',1);

// Conexión
include("includes/conexion.php");

// Header y navbar
include("includes/header.php");
include("includes/navbar.php");

// Obtener producto desde URL
$producto_id =
$_GET['id'] ?? 0;

// ===== GUARDAR MENSAJE =====
if(
    $_SERVER["REQUEST_METHOD"]
    == "POST"
){

    // Datos formulario
    $nombre =
    $_POST['nombre'];

    $correo =
    $_POST['correo'];

    $telefono =
    $_POST['telefono'];

    $mensaje =
    $_POST['mensaje'];

    $producto_id =
    $_POST['producto_id'];

    // Insertar en BD
    $sql =
    "INSERT INTO mensajes
    (
        nombre,
        correo,
        telefono,
        mensaje,
        producto_id
    )
    VALUES
    (
        '$nombre',
        '$correo',
        '$telefono',
        '$mensaje',
        '$producto_id'
    )";

    mysqli_query(
        $conexion,
        $sql
    );

    // Mensaje éxito
    $exito = true;
}
?>

<section class="contacto">

    <div class="contacto-box">

        <h1>
            Contactar Óptica
        </h1>

        <p>
            Déjanos tus datos y nos pondremos en contacto contigo.
        </p>

        <?php
        if(isset($exito)){
        ?>

        <div class="alerta-exito">

            Mensaje enviado correctamente ✔

        </div>

        <?php
        }
        ?>

        <!-- Formulario -->
        <form
        method="POST"
        class="form-contacto">

            <!-- Producto oculto -->
            <input
            type="hidden"
            name="producto_id"
            value="<?php
            echo $producto_id;
            ?>">

            <input
            type="text"
            name="nombre"
            placeholder="Nombre"
            required>

            <input
            type="email"
            name="correo"
            placeholder="Correo"
            required>

            <input
            type="text"
            name="telefono"
            placeholder="Teléfono">

            <textarea
            name="mensaje"
            placeholder="Mensaje"
            required>
            </textarea>

            <button type="submit">

                Enviar

            </button>

        </form>

    </div>

</section>

<?php
include("includes/footer.php");
?>