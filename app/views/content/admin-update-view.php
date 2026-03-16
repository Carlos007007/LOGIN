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
            <i class="fas fa-user-cog fa-fw"></i> &nbsp; Mi cuenta
        </h3>
        <?php
    } else {
        ?>
        <h3 class="font-roboto-condensed text-uppercase">
            <i class="fas fa-sync-alt fa-fw"></i> &nbsp; Actualizar usuario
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
        <form class="dashboard-container FormularioAjax" method="POST" autocomplete="off"
            action="<?php echo APP_URL; ?>app/ajax/userAjax.php">

            <p class="text-end text-muted font-roboto-condensed">
                <i class="fa-solid fa-clock-rotate-left fa-fw"></i> Ultima actualización:
                <?php echo date("d-m-Y h:i:s a", strtotime($datos['usuario_actualizado'])); ?>
            </p>

            <p class="text-center">
                <?php
                if (is_file("./app/views/assets/foto/" . $datos['usuario_foto'])) {
                    echo '<img src="' . APP_URL . 'app/views/assets/foto/' . $datos['usuario_foto'] . '" class="img-fluid rounded-circle" alt="Foto_usuario" style="width: 150px; height: 150px; object-fit: cover;">';
                } else {
                    echo '<img src="' . APP_URL . 'app/views/assets/avatar/' . $datos['usuario_foto'] . '" class="img-fluid rounded-circle" alt="Avatar_usuario" style="width: 150px; height: 150px; object-fit: cover;">';
                }
                ?>
                <br>
                <a href="<?php echo APP_URL; ?>admin-photo/<?php echo $url[1]; ?>/"
                    class="btn btn-outline-light btn-rounded mt-4" data-mdb-ripple-init data-mdb-ripple-color="dark"><i
                        class="fa-solid fa-photo-film fa-fw"></i> &nbsp; Actualizar foto</a>
            </p>

            <h2 class="font-roboto-condensed text-center">
                <?php echo $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " (" . $datos['usuario_cargo'] . ")"; ?>
            </h2>

            <input type="hidden" name="user_module" value="update">
            <input type="hidden" name="usuario_id" value="<?php echo $url[1]; ?>">

            <fieldset class="mb-4">
                <legend><i class="far fa-address-card"></i> &nbsp; Información personal</legend>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="mb-4">
                                <label for="usuario_tipo_documento" class="form-label"><i
                                        class="fa-solid fa-id-card-clip"></i> &nbsp; Tipo de documento</label>
                                <select class="form-control" name="usuario_tipo_documento" id="usuario_tipo_documento">
                                    <option value="" selected="">** Tipo de documento **</option>
                                    <?php
                                    echo utilitiesModel::generarSelect(DOCUMENTOS_USUARIOS, $datos['usuario_tipo_documento']);
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-4">
                                <label for="usuario_numero_documento" class="form-label"><i class="fa-solid fa-hashtag"></i>
                                    &nbsp; Numero de documento</label>
                                <div data-mdb-input-init class="form-outline mb-4">
                                    <input type="text" pattern="[a-zA-Z0-9-]{7,30}" class="form-control"
                                        name="usuario_numero_documento" id="usuario_numero_documento" maxlength="30"
                                        value="<?php echo $datos['usuario_numero_documento']; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-4">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}" class="form-control"
                                    name="usuario_nombre" id="usuario_nombre" maxlength="40"
                                    value="<?php echo $datos['usuario_nombre']; ?>" required>
                                <label for="usuario_nombre" class="form-label">Nombres
                                    <?php echo CAMPO_OBLIGATORIO; ?>
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}" class="form-control"
                                    name="usuario_apellido" id="usuario_apellido" maxlength="40"
                                    value="<?php echo $datos['usuario_apellido']; ?>" required>
                                <label for="usuario_apellido" class="form-label">Apellidos
                                    <?php echo CAMPO_OBLIGATORIO; ?>
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" pattern="[0-9()+]{8,25}" class="form-control" name="usuario_telefono"
                                    id="usuario_telefono" maxlength="25" value="<?php echo $datos['usuario_telefono']; ?>">
                                <label for="usuario_telefono" class="form-label">Teléfono</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="mb-4">
                                <span><strong><i class="fas fa-female"></i><i class="fas fa-male"></i> &nbsp; Seleccione el
                                        genero</strong></span>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="usuario_genero" value="Masculino"
                                        id="usuario_genero_masculino" <?php if ($datos['usuario_genero'] == "Masculino") {
                                            echo "checked";
                                        } ?> />
                                    <label class="form-check-label" for="usuario_genero_masculino">Masculino</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="usuario_genero" value="Femenino"
                                        id="usuario_genero_femenino" <?php if ($datos['usuario_genero'] == "Femenino") {
                                            echo "checked";
                                        } ?> />
                                    <label class="form-check-label" for="usuario_genero_femenino">Femenino</label>
                                </div>
                            </div>
                        </div>

                        <?php if ($_SESSION['cargo'] == "Administrador") { ?>
                            <div class="col-12 col-md-6">
                                <div class="mb-4">
                                    <span><strong><i class="fa-solid fa-user-tie"></i> &nbsp; Seleccione el
                                            cargo</strong></span>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="usuario_cargo" value="Administrador"
                                            id="usuario_cargo_administrador" <?php if ($datos['usuario_cargo'] == "Administrador") {
                                                echo "checked";
                                            } ?> />
                                        <label class="form-check-label" for="usuario_cargo_administrador">Administrador</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="usuario_cargo" value="Cajero"
                                            id="usuario_cargo_cajero" <?php if ($datos['usuario_cargo'] == "Cajero") {
                                                echo "checked";
                                            } ?> />
                                        <label class="form-check-label" for="usuario_cargo_cajero">Cajero</label>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    </div>
                </div>
            </fieldset>

            <fieldset class="mb-4">
                <legend><i class="fas fa-user-lock"></i> &nbsp; Datos de la cuenta</legend>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" pattern="[a-zA-Z0-9]{4,30}" class="form-control" name="usuario_usuario"
                                    id="usuario_usuario" maxlength="30" value="<?php echo $datos['usuario_usuario']; ?>"
                                    required>
                                <label for="usuario_usuario" class="form-label">Usuario
                                    <?php echo CAMPO_OBLIGATORIO; ?>
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="email" class="form-control" name="usuario_email" id="usuario_email"
                                    maxlength="100" value="<?php echo $datos['usuario_email']; ?>">
                                <label for="usuario_email" class="form-label">Email
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <p class="text-center font-roboto-condensed">Si desea actualizar la contraseña en el sistema
                                debe de introducir una
                                nueva contraseña y repetirla. Si NO desea actualizar la contraseña deje los campos vacíos.
                            </p>
                        </div>
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="password" class="form-control" name="usuario_clave_1" id="usuario_clave_1"
                                    pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100">
                                <label for="usuario_clave_1" class="form-label">Nueva contraseña
                                </label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="password" class="form-control" name="usuario_clave_2" id="usuario_clave_2"
                                    pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100">
                                <label for="usuario_clave_2" class="form-label">Repita nueva contraseña
                                </label>
                            </div>
                        </div>

                        <?php if ($_SESSION['cargo'] == "Administrador") { ?>
                            <div class="col-12">
                                <div class="mb-4">
                                    <span><strong>Seleccione el estado de la cuenta</strong></span>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="usuario_estado" value="Activa"
                                            id="usuario_estado_activa" <?php if ($datos['usuario_estado'] == "Activa") {
                                                echo "checked";
                                            } ?> />
                                        <label class="form-check-label" for="usuario_estado_activa">Activa</label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="usuario_estado" value="Deshabilitada"
                                            id="usuario_estado_deshabilitada" <?php if ($datos['usuario_estado'] == "Deshabilitada") {
                                                echo "checked";
                                            } ?> />
                                        <label class="form-check-label" for="usuario_estado_deshabilitada">Deshabilitada</label>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </fieldset>

            <fieldset class="mb-4">
                <legend><i class="fa-regular fa-user"></i> &nbsp; Confirme su identidad</legend>
                <p class="text-start font-roboto-condensed">Para poder actualizar los datos por favor ingrese su
                    USUARIO y CONTRASEÑA con la que ha iniciado sesión
                </p>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="text" class="form-control" id="login_usuario" name="login_usuario"
                                    pattern="[a-zA-Z0-9]{4,30}" maxlength="30" required>
                                <label for="login_usuario" class="form-label"><i class="fa-regular fa-user"></i> &nbsp;
                                    Usuario</label>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="password" class="form-control" id="login_clave" name="login_clave"
                                    pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
                                <label for="login_clave" class="form-label"><i class="fa-solid fa-unlock-keyhole"></i>
                                    &nbsp;
                                    Contraseña</label>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>

            <p class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-rounded"><i class="fas fa-sync-alt"></i> &nbsp;
                    ACTUALIZAR</button>
            </p>
            <p class="text-center font-roboto-condensed">
                <small>Los campos marcados con
                    <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios
                </small>
            </p>
        </form>
    <?php } else {
        require_once "./app/views/inc/error-alert.php";
    } ?>
</div>