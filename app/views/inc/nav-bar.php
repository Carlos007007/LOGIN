<?php
use app\models\utilitiesModel;
?>
<nav class="full-box navbar-info">
    <a href="javascript:void(0);" class="float-start" onclick="show_nav_lateral()">
        <i class="fas fa-exchange-alt fa-fw"></i>
    </a>
    <a href="<?php echo APP_URL; ?>dashboard/" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="bottom"
        title="Dashboard">
        <i class="fab fa-dashcube fa-fw"></i>
    </a>
    <a href="<?php echo APP_URL . "admin-update/" . utilitiesModel::encryption($_SESSION['id']); ?>/"
        data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="bottom" title="Mi cuenta">
        <i class="fas fa-user-cog fa-fw"></i>
    </a>
    <a class="btn-exit" href="<?php echo APP_URL . "app/ajax/loginAjax.php"; ?>"
        data-token="<?php echo $_SESSION['token']; ?>" data-mdb-ripple-init data-mdb-tooltip-init
        data-mdb-placement="bottom" title="Cerrar sesión">
        <i class="fas fa-sign-out-alt fa-fw"></i>
    </a>
</nav>