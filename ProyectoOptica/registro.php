<?php
include("includes/conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO usuarios
    (nombre,correo,telefono,password)
    VALUES
    ('$nombre','$correo','$telefono','$password')";

    if(mysqli_query($conexion,$sql)){
        echo "Usuario registrado";
    }else{
        echo "Error";
    }
}

include("includes/header.php");
include("includes/navbar.php");
?>

<section class="registro">

    <h2>Crear Cuenta</h2>

    <form method="POST">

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

        <input
        type="password"
        name="password"
        placeholder="Contraseña"
        required>

        <button type="submit">
            Registrarme
        </button>

    </form>

</section>

<?php
include("includes/footer.php");
?>