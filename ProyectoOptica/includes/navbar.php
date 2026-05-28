<?php
if(session_status() ==
PHP_SESSION_NONE){
    session_start();
}
?>

<header class="topbar">

    <div class="logo">
        <h1>El Hada de los Lentes</h1>
    </div>

   <nav>

    <a href="index.php">
        Inicio
    </a>

    <a href="catalogo.php">
        Catálogo
    </a>

    <?php
    if(isset($_SESSION['usuario'])){
    ?>

        <?php
        if($_SESSION['rol']=="admin"){
        ?>

            <a href="admin/dashboard.php">
                Panel
            </a>

        <?php
        }
        ?>

        <span>
            Hola,
            <?php echo $_SESSION['usuario']; ?>
        </span>

        <a href="logout.php">
            Salir
        </a>

    <?php
    }else{
    ?>

        <a href="registro.php">
            Registro
        </a>

        <a href="login.php">
            Login
        </a>

    <?php
    }
    ?>

</nav>

</header>