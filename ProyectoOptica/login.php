<?php
session_start();
include("includes/conexion.php");

$mensaje = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios
            WHERE correo='$correo'";

    $resultado = mysqli_query($conexion,$sql);

    if(mysqli_num_rows($resultado)==1){

        $usuario = mysqli_fetch_assoc($resultado);

        if(password_verify(
            $password,
            $usuario['password']
        )){

            $_SESSION['usuario'] =
            $usuario['nombre'];

            $_SESSION['rol'] =
            $usuario['rol'];

            header("Location:index.php");
            exit();

        }else{
            $mensaje =
            "Contraseña incorrecta";
        }

    }else{
        $mensaje =
        "Usuario no encontrado";
    }
}

include("includes/header.php");
include("includes/navbar.php");
?>

<section class="registro">

    <h2>Iniciar Sesión</h2>

    <form method="POST">

        <input
        type="email"
        name="correo"
        placeholder="Correo"
        required>

        <input
        type="password"
        name="password"
        placeholder="Contraseña"
        required>

        <button type="submit">
            Entrar
        </button>

        <p>
            <?php echo $mensaje; ?>
        </p>

    </form>

</section>

<?php
include("includes/footer.php");
?>