<?php

require_once "../../config/app.php";
require_once "../views/inc/session-start.php";
require_once "../../autoload.php";

use app\controllers\loginController;

if (isset($_POST['login_module'])) {

	if ($_POST['login_module'] == "login") {
		echo loginController::iniciarSesionControlador();
	}

	if ($_POST['login_module'] == "logout") {
		echo loginController::cerrarSesionControlador();
	}

} else {
	session_destroy();
	header("Location: " . APP_URL . "login/");
}