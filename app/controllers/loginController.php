<?php

namespace app\controllers;
use app\models\mainModel;
use app\models\validationsModel;
use app\models\utilitiesModel;

class loginController extends mainModel
{

	/*----------  Controlador iniciar sesion  ----------*/
	public static function iniciarSesionControlador()
	{

		# Limpiando y almacenando datos #
		$usuario = validationsModel::limpiarCadena($_POST['login_usuario']);
		$clave = validationsModel::limpiarCadena($_POST['login_clave']);

		# Verificando integridad de los datos #
		validationsModel::verificarCampo(campo: $usuario);
		validationsModel::verificarCampo(campo: $clave);

		validationsModel::verificarFormato(filtro: "[a-zA-Z0-9]{4,30}", campo: $usuario, texto: "El campo USUARIO no coincide con el formato solicitado");
		validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $clave, texto: "El campo CLAVE no coincide con el formato solicitado");


		# Verificando usuario #
		$check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_usuario='$usuario' AND usuario_estado!='Deshabilitada'");

		if ($check_usuario->rowCount() <= 0) {
			utilitiesModel::sweetAlert(texto: "Su usuario y contraseña son incorrectos, o pueda ser que su cuenta este desactivada");
		}
		mainModel::desconectar($check_usuario);

		$check_usuario = $check_usuario->fetch();

		# Verificando clave #
		if ($check_usuario['usuario_usuario'] != $usuario || !password_verify($clave, $check_usuario['usuario_clave'])) {
			utilitiesModel::sweetAlert(texto: "Su usuario y contraseña son incorrectos, o pueda ser que su cuenta este desactivada");
		}

		$_SESSION['id'] = $check_usuario['usuario_id'];
		$_SESSION['nombre'] = $check_usuario['usuario_nombre'];
		$_SESSION['apellido'] = $check_usuario['usuario_apellido'];
		$_SESSION['usuario'] = $check_usuario['usuario_usuario'];
		$_SESSION['foto'] = $check_usuario['usuario_foto'];
		$_SESSION['cargo'] = $check_usuario['usuario_cargo'];
		$_SESSION['token'] = md5(uniqid(mt_rand(), true));

		$alerta = [
			"tipo" => "redireccionar",
			"url" => APP_URL . "dashboard/"
		];

		echo json_encode($alerta);


	}


	/*----------  Controlador cerrar sesion  ----------*/
	public static function cerrarSesionControlador()
	{

		if ($_SESSION['token'] != $_POST['token']) {
			utilitiesModel::sweetAlert(texto: "No se pudo cerrar la sesión, por favor intente nuevamente");
		}

		session_destroy();

		$alerta = [
			"tipo" => "redireccionar",
			"url" => APP_URL . "login/"
		];

		echo json_encode($alerta);
	}


	/*----------  Controlador verificar sesion  ----------*/
	public static function verificarSesionControlador()
	{
		if (!isset($_SESSION['token']) || empty($_SESSION['token'])) {

			session_destroy();

			if (headers_sent()) {
				echo "<script> window.location.href='" . APP_URL . "login/'; </script>";
			} else {
				return header("Location: " . APP_URL . "login/");
			}
		}
	}

}