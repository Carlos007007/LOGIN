<?php
use app\models\utilitiesModel;
?>
<section class="full-box nav-lateral">
    <div class="full-box nav-lateral-bg" onclick="show_nav_lateral()"></div>
    <div class="full-box nav-lateral-content scroll">
        <figure class="full-box nav-lateral-avatar">
            <i class="far fa-times-circle" onclick="show_nav_lateral()"></i>
            <?php
            if (is_file("./app/views/assets/foto/" . $_SESSION['foto'])) {
                echo '<img src="' . APP_URL . 'app/views/assets/foto/' . $_SESSION['foto'] . '" class="img-fluid" alt="Foto_usuario" style="width: 150px; height: 150px; object-fit: cover;" >';
            } else {
                echo '<img src="' . APP_URL . 'app/views/assets/avatar/' . $_SESSION['foto'] . '" class="img-fluid" alt="Avatar_usuario" style="width: 150px; height: 150px; object-fit: cover;" >';
            }
            ?>
            <figcaption class="text-center">
                <?php echo $_SESSION['usuario']; ?> <br><small class="font-roboto-condensed">
                    (<?php echo $_SESSION['cargo']; ?>)
                </small>
            </figcaption>
        </figure>
        <div class="full-box nav-lateral-bar"></div>
        <nav class="full-box nav-lateral-menu">
            <ul>
                <li>
                    <a href="<?php echo APP_URL; ?>dashboard/"><i class="fab fa-dashcube fa-fw"></i> &nbsp;
                        Dashboard</a>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="fas fa-tag fa-fw"></i> &nbsp;
                        Categorías <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-plus fa-fw"></i>
                                &nbsp; Nueva categoría</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-clipboard-list fa-fw"></i>
                                &nbsp; Lista de categorías</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="fas fa-cash-register fa-fw"></i>
                        &nbsp; Cajas <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-plus fa-fw"></i> &nbsp;
                                Nueva caja</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de
                                cajas</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i
                            class="fa-regular fa-address-book fa-fw"></i> &nbsp;
                        Clientes <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="#"><i class="fas fa-plus fa-fw"></i>
                                &nbsp; Nuevo cliente</a>
                        </li>
                        <li>
                            <a href="#"><i class="fas fa-clipboard-list fa-fw"></i>
                                &nbsp; Lista de clientes</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="fa-solid fa-dolly fa-fw"></i> &nbsp;
                        Productos <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-plus fa-fw"></i>
                                &nbsp; Agregar producto</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-boxes fa-fw"></i> &nbsp;
                                Inventario de productos</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-stopwatch-20 fa-fw"></i>
                                &nbsp; Productos en stock mínimo</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i
                            class="fas fa-file-invoice-dollar fa-fw"></i> &nbsp; Pedidos <i
                            class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-shopping-basket fa-fw"></i>
                                &nbsp; Nuevo pedido</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-file-invoice-dollar fa-fw"></i> &nbsp;
                                Pedidos realizados</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-truck-loading fa-fw"></i>
                                &nbsp; Pedidos pendientes</a>
                        </li>
                        <li>
                            <a href="javascript:void(0);"><i class="far fa-calendar-times fa-fw"></i>
                                &nbsp; Pedidos cancelados</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="fa-solid fa-user-tie fa-fw"></i>
                        &nbsp; Usuarios <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="<?php echo APP_URL; ?>admin-new/"><i class="fas fa-plus fa-fw"></i>
                                &nbsp; Nuevo usuario</a>
                        </li>
                        <li>
                            <a href="<?php echo APP_URL; ?>admin-list/"><i class="fas fa-clipboard-list fa-fw"></i>
                                &nbsp; Lista de usuarios</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="far fa-file-pdf fa-fw"></i> &nbsp;
                        Reportes <i class="fas fa-chevron-down"></i></a>
                    <ul>
                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-hand-holding-usd fa-fw"></i>
                                &nbsp; Reporte general de ventas</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="javascript:void(0);" class="nav-btn-submenu"><i class="fas fa-cogs fa-fw"></i> &nbsp;
                        Configuraciones <i class="fas fa-chevron-down"></i></a>
                    <ul>

                        <li>
                            <a href="javascript:void(0);"><i class="fas fa-store-alt fa-fw"></i>
                                &nbsp; Empresa</a>
                        </li>

                        <li>
                            <a
                                href="<?php echo APP_URL . "admin-update/" . utilitiesModel::encryption($_SESSION['id']); ?>/"><i
                                    class=" fas fa-user-cog fa-fw"></i>
                                &nbsp; Mi cuenta</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#"><i class="fa-solid fa-list-ul fa-fw"></i> &nbsp;
                        Bitácora</a>
                </li>

                <li>
                    <a class="btn-exit" href="<?php echo APP_URL . "app/ajax/loginAjax.php"; ?>"
                        data-token="<?php echo $_SESSION['token']; ?>"><i class="fas fa-sign-out-alt fa-fw"></i> &nbsp;
                        Cerrar sesión</a>
                </li>
            </ul>
        </nav>
    </div>
</section>