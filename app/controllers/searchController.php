<?php

namespace app\controllers;

use app\models\utilitiesModel;
use app\models\validationsModel;

class searchController
{

    /*----------  Controlador modulos de busquedas  ----------*/
    protected static function modulosBusquedaControlador($modulo)
    {

        $listaModulos = ['admin-list'];

        if (in_array($modulo, $listaModulos)) {
            return false;
        } else {
            return true;
        }
    }


    /*----------  Controlador iniciar busqueda  ----------*/
    public static function iniciarBuscadorControlador()
    {

        $url = validationsModel::limpiarCadena($_POST['modulo_url']);
        $texto = validationsModel::limpiarCadena($_POST['txt_buscador']);

        if (searchController::modulosBusquedaControlador($url)) {
            utilitiesModel::sweetAlert(texto: "No podemos procesar la petición en este momento.");
        }

        if ($texto == "") {
            utilitiesModel::sweetAlert(texto: "Introduce un termino de busqueda.");
        }

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ\- ]{1,30}", campo: $texto, texto: "El termino de busqueda no coincide con el formato solicitado.");

        $_SESSION[$url] = $texto;

        $alerta = [
            "tipo" => "redireccionar",
            "url" => APP_URL . $url . "/"
        ];

        echo json_encode($alerta);
    }


    /*----------  Controlador eliminar busqueda  ----------*/
    public static function eliminarBuscadorControlador()
    {

        $url = validationsModel::limpiarCadena($_POST['modulo_url']);

        if (searchController::modulosBusquedaControlador($url)) {
            utilitiesModel::sweetAlert(texto: "No podemos procesar la petición en este momento.");
        }

        unset($_SESSION[$url]);

        $alerta = [
            "tipo" => "redireccionar",
            "url" => APP_URL . $url . "/"
        ];

        echo json_encode($alerta);
    }

}