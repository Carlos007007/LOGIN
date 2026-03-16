<?php
use app\controllers\userController;
use app\models\utilitiesModel;
use app\models\validationsModel;

$id = utilitiesModel::decryption($url[1]);
?>
<!-- Page header -->
<div class="full-box page-header">
    <?php
    if ($_SESSION['id'] == $id) {
        ?>
        <h3 class="font-roboto-condensed text-uppercase">
            <i class="fa-solid fa-photo-film fa-fw"></i> &nbsp; Mi foto
        </h3>
        <?php
    } else {
        ?>
        <h3 class="font-roboto-condensed text-uppercase">
            <i class="fa-solid fa-photo-film fa-fw"></i> &nbsp; Actualizar foto usuario
        </h3>
        <?php
    }

    require_once "./app/views/desc/admin-desc.php";

    ?>
</div>

<div class="container-fluid">
    <ul class="nav nav-tabs nav-justified mb-3">
        <?php require_once "./app/views/menu/admin-menu.php"; ?>
    </ul>
</div>

<div class="container-fluid">
    <?php

    require_once "./app/views/inc/btn-back.php";
    $id = validationsModel::limpiarCadena($id);

    $datos = userController::seleccionarDatos("Unico", "usuario", "usuario_id", $id);

    if ($datos->rowCount() == 1) {
        $datos = $datos->fetch();
        1
            ?>
        <div class="container dashboard-container">

            <p class="text-end text-muted font-roboto-condensed">
                <i class="fa-solid fa-clock-rotate-left fa-fw"></i> Ultima actualización:
                <?php echo date("d-m-Y h:i:s a", strtotime($datos['usuario_actualizado'])); ?>
            </p>

            <p class="text-center pt-3">
                <?php
                if (is_file("./app/views/assets/foto/" . $datos['usuario_foto'])) {
                    echo '
                    <img src="' . APP_URL . 'app/views/assets/foto/' . $datos['usuario_foto'] . '" class="img-fluid rounded-circle" alt="Foto_usuario" style="width: 150px; height: 150px; object-fit: cover;">

                    <form class="FormularioAjax text-center" action="' . APP_URL . 'app/ajax/userAjax.php" method="POST">
                        <input type="hidden" name="user_module" value="delete_photo">
                        <input type="hidden" name="usuario_id" value="' . utilitiesModel::encryption($datos['usuario_id']) . '">
                        <button type="submit" class="btn btn-danger btn-sm btn-rounded"><i class="far fa-trash-alt fa-fw"></i> &nbsp;
                            Eliminar foto</button>
                    </form>
                    ';
                } else {
                    echo '<img src="' . APP_URL . 'app/views/assets/avatar/' . $datos['usuario_foto'] . '" class="img-fluid rounded-circle" alt="Avatar_usuario" style="width: 150px; height: 150px; object-fit: cover;">';
                }
                ?>
            </p>

            <h2 class="font-roboto-condensed text-center pb-3">
                <?php echo $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " (" . $datos['usuario_cargo'] . ")"; ?>
            </h2>

            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-6">
                        <fieldset class="pt-5 pb-5">
                            <legend><i class="fa-regular fa-images"></i> &nbsp; Actualizar foto</legend>
                            <form class="container-fluid FormularioAjax"
                                action="<?php echo APP_URL; ?>app/ajax/userAjax.php" method="POST"
                                enctype="multipart/form-data">

                                <input type="hidden" name="user_module" value="update_photo">
                                <input type="hidden" name="usuario_id"
                                    value="<?php echo utilitiesModel::encryption($datos['usuario_id']); ?>">

                                <label for="usuario_foto" class="form-label">Tipos de archivos permitidos: JPG,
                                    JPEG, PNG.
                                    Tamaño máximo 5MB. Resolución recomendada 500px X 500px o superior manteniendo
                                    el aspecto
                                    cuadrado (1:1)</label>

                                <input class="form-control form-control-sm" id="usuario_foto" accept=".jpg, .png, .jpeg"
                                    name="usuario_foto" type="file" />

                                <p class="text-center mt-4">
                                    <button type="submit" class="btn btn-success btn-rounded"><i
                                            class="fas fa-sync-alt"></i> &nbsp;
                                        ACTUALIZAR FOTO</button>
                                </p>
                            </form>
                        </fieldset>
                    </div>
                </div>
            </div>

        </div>
    <?php } else {
        require_once "./app/views/inc/error-alert.php";
    } ?>
</div>