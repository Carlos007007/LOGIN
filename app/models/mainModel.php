<?php

namespace app\models;
use \PDO;
use app\models\validationsModel;

if (file_exists(__DIR__ . "/../../config/server.php")) {
	require_once __DIR__ . "/../../config/server.php";
}

class mainModel
{

	private static $server = DB_SERVER;
	protected static $db = DB_NAME;
	private static $user = DB_USER;
	private static $pass = DB_PASS;


	/*----------  Funcion conectar a BD  ----------*/
	protected static function conectar()
	{
		$conexion = new PDO("mysql:host=" . mainModel::$server . ";dbname=" . mainModel::$db, mainModel::$user, mainModel::$pass);
		$conexion->exec("SET CHARACTER SET utf8");
		return $conexion;
	}


	/*----------  Funcion desconectar de DB  ----------*/
	protected static function desconectar($consulta)
	{
		global $conexion, $consulta;
		$consulta = null;
		$conexion = null;
		return $consulta;
	}


	/*----------  Funcion ejecutar consultas  ----------*/
	protected static function ejecutarConsulta($consulta)
	{
		$sql = mainModel::conectar()->prepare($consulta);
		$sql->execute();
		return $sql;
	}


	/*----------  Funcion para ejecutar una consulta INSERT preparada  ----------*/
	protected static function guardarDatos($tabla, $datos)
	{

		$query = "INSERT INTO $tabla (";

		$C = 0;
		foreach ($datos as $clave) {
			if ($C >= 1) {
				$query .= ",";
			}
			$query .= $clave["campo_nombre"];
			$C++;
		}

		$query .= ") VALUES(";

		$C = 0;
		foreach ($datos as $clave) {
			if ($C >= 1) {
				$query .= ",";
			}
			$query .= "'" . $clave["campo_valor"] . "'";
			$C++;
		}

		$query .= ")";

		$sql = mainModel::conectar();
		$sql->beginTransaction();
		$sql->prepare($query);

		$sql->exec($query);

		return $sql;
	}


	/*---------- Funcion seleccionar datos ----------*/
	public static function seleccionarDatos($tipo, $tabla, $campo, $id)
	{
		$tipo = validationsModel::limpiarCadena($tipo);
		$tabla = validationsModel::limpiarCadena($tabla);
		$campo = validationsModel::limpiarCadena($campo);
		$id = validationsModel::limpiarCadena($id);

		if ($tipo == "Unico") {
			$sql = mainModel::conectar()->prepare("SELECT * FROM $tabla WHERE $campo=:ID");
			$sql->bindParam(":ID", $id);
		} elseif ($tipo == "Normal") {
			$sql = mainModel::conectar()->prepare("SELECT $campo FROM $tabla");
		}
		$sql->execute();

		return $sql;
	}


	/*----------  Funcion para ejecutar una consulta UPDATE preparada  ----------*/
	protected static function actualizarDatos($tabla, $datos, $condicion)
	{

		$query = "UPDATE $tabla SET ";

		$C = 0;
		foreach ($datos as $clave) {
			if ($C >= 1) {
				$query .= ",";
			}
			$query .= $clave["campo_nombre"] . "='" . $clave["campo_valor"] . "'";
			$C++;
		}

		$query .= " WHERE " . $condicion["condicion_campo"] . "='" . $condicion["condicion_valor"] . "'";

		$sql = mainModel::conectar();
		$sql->beginTransaction();
		$sql->prepare($query);

		$sql->exec($query);

		return $sql;
	}


	/*---------- Funcion eliminar registro ----------*/
	protected static function eliminarRegistro($tabla, $campo, $id)
	{

		$query = "DELETE FROM $tabla WHERE $campo='$id'";

		$sql = mainModel::conectar();
		$sql->beginTransaction();

		$sql->prepare($query);

		$sql->exec($query);

		return $sql;
	}

}