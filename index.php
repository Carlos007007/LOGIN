<?php
require_once "./config/app.php";
require_once "./autoload.php";
require_once "./app/views/inc/session-start.php";

if (isset($_GET['views'])) {
    $url = explode("/", $_GET['views']);
} else {
    $url = ["login"];
}
?>
<!DOCTYPE html>
<html lang="es" data-mdb-theme="dark">

<head>
    <?php require_once "./app/views/inc/head.php"; ?>
</head>

<body>

    <?php
    use app\controllers\viewsController;
    use app\controllers\loginController;
    $vista = viewsController::obtenerVistasControlador($url[0]);

    if ($vista == "login" || $vista == "404") {
        require_once "./app/views/content/" . $vista . "-view.php";
    } else {
        loginController::verificarSesionControlador();
        ?>

        <!-- Main container -->
        <main class="full-box main-container">
            <!-- Nav lateral -->
            <?php include "./app/views/inc/nav-lateral.php"; ?>

            <!-- Page content -->
            <section class="full-box page-content scroll">

                <!-- Nav bar -->
                <?php
                include "./app/views/inc/nav-bar.php";
                require_once $vista;
                ?>

            </section>
        </main>

        <?php
    }
    require_once "./app/views/inc/script.php";
    ?>
</body>

</html>