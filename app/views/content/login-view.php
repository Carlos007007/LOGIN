<div class="login-background">
    <div class="login-container">
        <div class="login-content">
            <p class="text-center pb-3 pt-3">
                <i class="fa-regular fa-user fa-6x login-icon"></i>
            </p>
            <form class="FormularioAjax" action="<?php echo APP_URL; ?>app/ajax/loginAjax.php" method="POST"
                autocomplete="off">

                <input type="hidden" name="login_module" value="login">

                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="text" class="form-control" id="login_usuario" name="login_usuario"
                        pattern="[a-zA-Z0-9]{4,30}" maxlength="30" required>
                    <label for="login_usuario" class="form-label"><i class="fa-regular fa-user"></i> &nbsp;
                        Usuario</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                    <input type="password" class="form-control" id="login_clave" name="login_clave"
                        pattern="[a-zA-Z0-9$@.-]{7,100}" maxlength="100" required>
                    <label for="login_clave" class="form-label"><i class="fa-solid fa-unlock-keyhole"></i> &nbsp;
                        Contraseña</label>
                </div>

                <button type="submit" class="btn btn-info btn-rounded text-center mb-4 w-100"><i
                        class="fa-regular fa-paper-plane"></i> &nbsp; LOG IN</button>

            </form>
        </div>
    </div>
</div>