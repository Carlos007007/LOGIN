<?php

namespace app\controllers;
use app\models\viewsModel;

class viewsController extends viewsModel
{

	/*---------- Controlador obtener vistas ----------*/
	public static function obtenerVistasControlador($vista)
	{
		if ($vista != "") {
			$respuesta = viewsModel::obtenerVistasModelo($vista);
		} else {
			$respuesta = "login";
		}
		return $respuesta;
	}
}