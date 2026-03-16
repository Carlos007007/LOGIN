<?php

require_once "../../config/app.php";
require_once "../views/inc/session-start.php";
require_once "../../autoload.php";

use app\controllers\searchController;

if (isset($_POST['search_module'])) {

    if ($_POST['search_module'] == "search") {
        searchController::iniciarBuscadorControlador();
    }

    if ($_POST['search_module'] == "delete") {
        searchController::eliminarBuscadorControlador();
    }

} else {
    session_destroy();
    header("Location: " . APP_URL . "login/");
}