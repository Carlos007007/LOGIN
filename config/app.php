<?php

const APP_URL = "http://localhost/LOGIN/";
const APP_NAME = "LOGIN";
const APP_SESSION_NAME = "LOGIN";

/*----------  Tipos de documentos  ----------*/
const DOCUMENTOS_USUARIOS = ["DUI", "DNI", "Cedula", "Licencia", "Pasaporte", "Otro", "Sin documento"];


/*----------  Marcador de campos obligatorios (Font Awesome) ----------*/
const CAMPO_OBLIGATORIO = '&nbsp; <i class="fa-regular fa-pen-to-square"></i> &nbsp;';

/*----------  Zona horaria  ----------*/
date_default_timezone_set("America/El_Salvador");

/*
	Configuración de zona horaria de tu país, para más información visita
	http://php.net/manual/es/function.date-default-timezone-set.php
	http://php.net/manual/es/timezones.php
*/