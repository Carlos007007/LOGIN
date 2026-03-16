<?php
use app\controllers\userController;
?>
<!-- Page header -->
<div class="full-box page-header">
    <h3 class="font-roboto-condensed text-uppercase">
        <i class="fas fa-clipboard-list fa-fw"></i> &nbsp; Lista de usuarios
    </h3>
    <?php require_once "./app/views/desc/admin-desc.php"; ?>
</div>

<div class="container-fluid">
    <ul class="nav nav-tabs nav-justified mb-3">
        <?php require_once "./app/views/menu/admin-menu.php"; ?>
    </ul>
</div>

<div class="container-fluid">
    <div class="dashboard-container">
        <?php if (isset($_SESSION[$url[0]]) && !empty($_SESSION[$url[0]])) { ?>
            <form class="mb-4 FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/searchAjax.php" method="POST">
                <input type="hidden" name="search_module" value="delete">
                <input type="hidden" name="modulo_url" value="<?php echo $url[0]; ?>">
                <p class="lead text-center roboto-condensed-regular">Resultados de la búsqueda <span
                        class="font-weight-bold">“<?php echo $_SESSION[$url[0]]; ?>”
                    </span></p>
                <p class="text-center">
                    <button type="submit" class="btn btn-danger"><i class="far fa-trash-alt"></i> &nbsp; Eliminar
                        búsqueda</button>
                </p>
            </form>
        <?php } else { ?>

            <form class="mb-4 pt-4 FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/searchAjax.php" method="POST"
                autocomplete="off">
                <input type="hidden" name="search_module" value="search">
                <input type="hidden" name="modulo_url" value="<?php echo $url[0]; ?>">
                <div class="container-fluid">
                    <div class="row d-flex justify-content-end">
                        <div class="col-12 col-md-6">

                            <div class="input-group mb-3">
                                <input type="text" class="form-control" pattern="[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,30}"
                                    name="txt_buscador" maxlength="30" placeholder="¿Qué estás buscando?"
                                    aria-label="¿Qué estás buscando?" aria-describedby="txt_buscador" />
                                <button class="btn btn-outline-secondary" type="submit" id="txt_buscador"
                                    data-mdb-ripple-init data-mdb-ripple-color="dark">
                                    <i class="fas fa-search"></i> &nbsp; Buscar
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
            <?php
            $_SESSION[$url[0]] = "";
        }

        echo userController::listarUsuarioControlador($url[1], 15, $url[0], $_SESSION[$url[0]]);
        ?>
    </div>
</div>