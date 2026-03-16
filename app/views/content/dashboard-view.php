<?php
use app\controllers\userController;
?>
<!-- Page header -->
<div class="full-box page-header">
    <h3 class="font-roboto-condensed text-uppercase">
        <i class="fab fa-dashcube fa-fw"></i> &nbsp; DASHBOARD
    </h3>
    <p class="lead">
        ¡Bienvenido <strong>
            <?php echo $_SESSION['nombre'] . " " . $_SESSION['apellido']; ?>
        </strong>! Este es el panel principal del sistema acá podrá encontrar atajos para acceder a los distintos
        listados de cada módulo del sistema.
    </p>
</div>

<!-- Content -->
<div class="full-box tile-container">

    <a href="#" class="tile">
        <div class="tile-tittle">Categorías</div>
        <div class="tile-icon">
            <i class="fas fa-tag fa-fw"></i>
            <p>
                2 Registradas
            </p>
        </div>
    </a>

    <a href="#" class="tile">
        <div class="tile-tittle">Cajas</div>
        <div class="tile-icon">
            <i class="fas fa-cash-register fa-fw"></i>
            <p>
                7 Registradas
            </p>
        </div>
    </a>

    <a href="#" class="tile">
        <div class="tile-tittle">Clientes</div>
        <div class="tile-icon">
            <i class="fa-regular fa-address-book fa-fw"></i>
            <p>
                9 Registrados
            </p>
        </div>
    </a>

    <a href="#" class="tile">
        <div class="tile-tittle">Productos</div>
        <div class="tile-icon">
            <i class="fa-solid fa-dolly fa-fw"></i>
            <p>
                10 Registrados
            </p>
        </div>
    </a>

    <?php
        $total_usuarios = userController::seleccionarDatos("Normal", "usuario", "usuario_id", 0);
    ?>

    <a href="<?php echo APP_URL; ?>admin-list/" class="tile">
        <div class="tile-tittle">Usuarios</div>
        <div class="tile-icon">
            <i class="fa-solid fa-user-tie fa-fw"></i>
            <p>
                <?php echo ($total_usuarios->rowCount()); ?> Registrados
            </p>
        </div>
    </a>

    <a href="#" class="tile">
        <div class="tile-tittle">Pedidos</div>
        <div class="tile-icon">
            <i class="fas fa-file-invoice-dollar fa-fw"></i>
            <p>
                2 Registrados
            </p>
        </div>
    </a>

</div>