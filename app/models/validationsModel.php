<?php

namespace app\models;
use app\models\utilitiesModel;

class validationsModel
{
    /*----------  Funcion limpiar cadenas  ----------*/
    public static function limpiarCadena($cadena)
    {

        $palabras = ["<script>", "</script>", "<script src", "<script type=", "SELECT * FROM", "SELECT ", " SELECT ", " WHERE ", "DELETE FROM", "INSERT INTO", "DROP TABLE", "DROP DATABASE", "TRUNCATE TABLE", "SHOW TABLES", "SHOW DATABASES", "<?php", "?>", "--", "^", "==", ";", "::", "'or", "1=1", "'or 1=1"];

        $cadena = trim($cadena);
        $cadena = stripslashes($cadena);

        foreach ($palabras as $palabra) {
            $cadena = str_ireplace($palabra, "", $cadena);
        }

        $cadena = trim($cadena);
        $cadena = stripslashes($cadena);

        return $cadena;
    }


    /*---------- Funcion verificar formato (expresion regular) ----------*/
    public static function verificarFormato($filtro, $campo, $titulo = "Formato o valor no valido", $texto = "El campo no coincide con el formato solicitado", $tema = "dark")
    {
        if (!preg_match("/^" . $filtro . "$/", $campo)) {
            utilitiesModel::sweetAlert(titulo: $titulo, texto: $texto, tema: $tema, icono: "error");
            exit();
        }
    }


    /*---------- Funcion verificar campos obligatorios ----------*/
    public static function verificarCampo($campo, $titulo = "Ocurrió un error inesperado", $texto = "No has llenado todos los campos que son obligatorios", $tema = "dark")
    {
        if (empty($campo) || $campo == "") {
            utilitiesModel::sweetAlert(titulo: $titulo, texto: $texto, tema: $tema, icono: "error");
            exit();
        }
    }


    /*---------- Funcion verificar fechas ----------*/
    public static function verificarFecha($fecha, $titulo = "Ocurrió un error inesperado", $texto = "Ha ingresado una fecha no valida", $tema = "dark")
    {
        $valores = explode('-', $fecha);
        if (!count($valores) == 3 && !checkdate($valores[1], $valores[2], $valores[0])) {
            utilitiesModel::sweetAlert(titulo: $titulo, texto: $texto, tema: $tema, icono: "error");
            exit();
        }
    }
}