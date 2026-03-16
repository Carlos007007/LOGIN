<?php
use app\models\utilitiesModel;
?>
<!-- Page header -->
<div class="full-box page-header">
    <h3 class="font-roboto-condensed text-uppercase">
        <i class="fas fa-plus fa-fw"></i> &nbsp; Nuevo usuario
    </h3>
    <?php require_once "./app/views/desc/admin-desc.php"; ?>
</div>

<div class="container-fluid">
    <ul class="nav nav-tabs nav-justified mb-3">
        <?php require_once "./app/views/menu/admin-menu.php"; ?>
    </ul>
</div>

<div class="container-fluid">
    <form class="dashboard-container FormularioAjax" method="POST" autocomplete="off"
        action="<?php echo APP_URL; ?>app/ajax/userAjax.php" enctype="multipart/form-data">

        <input type="hidden" name="user_module" value="save">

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
                                echo utilitiesModel::generarSelect(DOCUMENTOS_USUARIOS, "VACIO");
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
                                    name="usuario_numero_documento" id="usuario_numero_documento" maxlength="30">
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
                                name="usuario_nombre" id="usuario_nombre" maxlength="40" required>
                            <label for="usuario_nombre" class="form-label">Nombres
                                <?php echo CAMPO_OBLIGATORIO; ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}" class="form-control"
                                name="usuario_apellido" id="usuario_apellido" maxlength="40" required>
                            <label for="usuario_apellido" class="form-label">Apellidos
                                <?php echo CAMPO_OBLIGATORIO; ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" pattern="[0-9()+]{8,25}" class="form-control" name="usuario_telefono"
                                id="usuario_telefono" maxlength="25">
                            <label for="usuario_telefono" class="form-label">Teléfono</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-4">
                            <span><strong><i class="fas fa-female"></i><i class="fas fa-male"></i> &nbsp; Seleccione el
                                    genero</strong></span>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="usuario_genero" value="Masculino"
                                    id="usuario_genero_masculino" checked />
                                <label class="form-check-label" for="usuario_genero_masculino">Masculino</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="usuario_genero" value="Femenino"
                                    id="usuario_genero_femenino" />
                                <label class="form-check-label" for="usuario_genero_femenino">Femenino</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="mb-4">
                            <span><strong><i class="fa-solid fa-user-tie"></i> &nbsp; Seleccione el
                                    cargo</strong></span>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="usuario_cargo" value="Administrador"
                                    id="usuario_cargo_administrador" checked />
                                <label class="form-check-label" for="usuario_cargo_administrador">Administrador</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="usuario_cargo" value="Cajero"
                                    id="usuario_cargo_cajero" />
                                <label class="form-check-label" for="usuario_cargo_cajero">Cajero</label>
                            </div>
                        </div>
                    </div>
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
                                id="usuario_usuario" maxlength="30" required>
                            <label for="usuario_usuario" class="form-label">Usuario
                                <?php echo CAMPO_OBLIGATORIO; ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="email" class="form-control" name="usuario_email" id="usuario_email"
                                maxlength="100">
                            <label for="usuario_email" class="form-label">Email
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="password" class="form-control" name="usuario_clave_1" id="usuario_clave_1"
                                pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
                            <label for="usuario_clave_1" class="form-label">Contraseña
                                <?php echo CAMPO_OBLIGATORIO; ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div data-mdb-input-init class="form-outline mb-4">
                            <input type="password" class="form-control" name="usuario_clave_2" id="usuario_clave_2"
                                pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
                            <label for="usuario_clave_2" class="form-label">Repita contraseña
                                <?php echo CAMPO_OBLIGATORIO; ?>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb-4">
                            <span><strong>Seleccione el estado de la cuenta</strong></span>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="usuario_estado" value="Activa"
                                    id="usuario_estado_activa" checked />
                                <label class="form-check-label" for="usuario_estado_activa">Activa</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="usuario_estado" value="Deshabilitada"
                                    id="usuario_estado_deshabilitada" />
                                <label class="form-check-label" for="usuario_estado_deshabilitada">Deshabilitada</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>

        <fieldset class="mb-4">
            <legend><i class="fa-regular fa-image"></i> &nbsp; Foto</legend>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-md-5">
                        <label for="usuario_foto" class="form-label">Tipos de archivos permitidos: JPG, JPEG, PNG.
                            Tamaño máximo 5MB. Resolución recomendada 500px X 500px o superior manteniendo el aspecto
                            cuadrado (1:1)</label>
                        <input class="form-control form-control-sm" id="usuario_foto" accept=".jpg, .png, .jpeg"
                            name="usuario_foto" type="file" />
                    </div>
                </div>
            </div>
        </fieldset>

        <p class="text-center mt-4">
            <button type="submit" class="btn btn-primary btn-rounded"><i class="far fa-save"></i> &nbsp;
                GUARDAR</button>
        </p>
        <p class="text-center font-roboto-condensed">
            <small>Los campos marcados con <?php echo CAMPO_OBLIGATORIO; ?> son obligatorios</small>
        </p>
    </form>
</div>