<?php

require_once "../../config/app.php";
require_once "../views/inc/session-start.php";
require_once "../../autoload.php";

use app\controllers\userController;

if (isset($_POST['user_module'])) {

    if ($_POST['user_module'] == "save") {
        userController::registrarUsuarioControlador();
    }

    if ($_POST['user_module'] == "delete") {
        userController::eliminarUsuarioControlador();
    }

    if ($_POST['user_module'] == "update") {
        userController::actualizarUsuarioControlador();
    }

    if ($_POST['user_module'] == "delete_photo") {
        userController::eliminarFotoUsuarioControlador();
    }

    if ($_POST['user_module'] == "update_photo") {
        userController::actualizarFotoUsuarioControlador();
    }

} else {
    session_destroy();
    header("Location: " . APP_URL . "login/");
}