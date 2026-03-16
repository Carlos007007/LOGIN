<?php

namespace app\controllers;
use app\models\mainModel;
use app\models\validationsModel;
use app\models\utilitiesModel;

class userController extends mainModel
{
    /*----------  Controlador registrar usuario  ----------*/
    public static function registrarUsuarioControlador()
    {

        # Comprobando privilegios #
        if ($_SESSION['cargo'] != "Administrador") {
            utilitiesModel::sweetAlert(texto: "No tienes los permisos necesarios para realizar esta operación en el sistema.");
        }

        # Limpiando y almacenando datos #
        $tipo_documento = validationsModel::limpiarCadena($_POST['usuario_tipo_documento']);
        $numero_documento = validationsModel::limpiarCadena($_POST['usuario_numero_documento']);
        $nombre = validationsModel::limpiarCadena($_POST['usuario_nombre']);
        $apellido = validationsModel::limpiarCadena($_POST['usuario_apellido']);
        $telefono = validationsModel::limpiarCadena($_POST['usuario_telefono']);
        $genero = validationsModel::limpiarCadena($_POST['usuario_genero']);
        $cargo = validationsModel::limpiarCadena($_POST['usuario_cargo']);

        $usuario = validationsModel::limpiarCadena($_POST['usuario_usuario']);
        $email = validationsModel::limpiarCadena($_POST['usuario_email']);
        $clave_1 = validationsModel::limpiarCadena($_POST['usuario_clave_1']);
        $clave_2 = validationsModel::limpiarCadena($_POST['usuario_clave_2']);
        $estado = validationsModel::limpiarCadena($_POST['usuario_estado']);


        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $nombre);
        validationsModel::verificarCampo(campo: $apellido);
        validationsModel::verificarCampo(campo: $genero);
        validationsModel::verificarCampo(campo: $cargo);
        validationsModel::verificarCampo(campo: $usuario);
        validationsModel::verificarCampo(campo: $clave_1);
        validationsModel::verificarCampo(campo: $clave_2);
        validationsModel::verificarCampo(campo: $estado);


        # Verificando integridad de los datos #
        validationsModel::verificarFormato(filtro: "[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}", campo: $nombre, texto: "El NOMBRE no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}", campo: $apellido, texto: "El APELLIDO no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9]{4,30}", campo: $usuario, texto: "El USUARIO no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $clave_1, texto: "Las CLAVES no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $clave_2, texto: "Las CLAVES no coincide con el formato solicitado");

        if ($numero_documento != "") {
            validationsModel::verificarFormato(filtro: "[a-zA-Z0-9-]{7,30}", campo: $numero_documento, texto: "El NUMERO DE DOCUMENTO no coincide con el formato solicitado");
        }

        if ($telefono != "") {
            validationsModel::verificarFormato(filtro: "[0-9()+]{8,25}", campo: $telefono, texto: "El TELEFONO no coincide con el formato solicitado");
        }

        if ($email != "") {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                utilitiesModel::sweetAlert(texto: "Ha ingresado un correo electrónico no valido.");
            }
        }

        if ($genero != "Masculino" && $genero != "Femenino") {
            utilitiesModel::sweetAlert(texto: "El genero del usuario no es correcto.");
        }

        if ($cargo != "Administrador" && $cargo != "Cajero") {
            utilitiesModel::sweetAlert(texto: "El cargo del usuario no es correcto.");
        }

        if ($estado != "Activa" && $estado != "Deshabilitada") {
            utilitiesModel::sweetAlert(texto: "El estado de la cuenta no es correcto.");
        }

        if (!in_array($tipo_documento, DOCUMENTOS_USUARIOS)) {
            utilitiesModel::sweetAlert(texto: "El tipo de documento no es correcto.");
        }

        if ($tipo_documento != "Sin documento" && $numero_documento == "") {
            utilitiesModel::sweetAlert(titulo: "Error en documento", texto: "Debe de introducir un numero de documento valido ($tipo_documento).");
        }


        # Verificando numero de documento en DB #
        if ($tipo_documento != "Sin documento" && $numero_documento != "") {
            $check_documento = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_tipo_documento='$tipo_documento' AND usuario_numero_documento='$numero_documento'");
            if ($check_documento->rowCount() >= 1) {
                utilitiesModel::sweetAlert(titulo: "Error en documento", texto: "El tipo y numero de documento que ha ingresado ya se encuentra registrado en el sistema.");
            }
            mainModel::desconectar($check_documento);
        }


        # Verificando usuario en DB #
        $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_usuario='$usuario'");
        if ($check_usuario->rowCount() >= 1) {
            utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "El nombre de usuario que ha ingresado ya se encuentra registrado en el sistema.");
        }
        mainModel::desconectar($check_usuario);


        # Verificando contraseñas #
        if ($clave_1 != $clave_2) {
            utilitiesModel::sweetAlert(titulo: "Error contraseñas incorrectas", texto: "Las contraseñas que acaba de ingresar no coinciden.");
        } else {
            $clave = password_hash($clave_1, PASSWORD_BCRYPT, ["cost" => 10]);
        }


        # Directorios de imagenes #
        $img_dir = '../views/assets/foto/';

        # Comprobando si se ha seleccionado una imagen #
        if ($_FILES['usuario_foto']['name'] != "" && $_FILES['usuario_foto']['size'] > 0) {

            # Comprobando formato de las imagenes #
            if (mime_content_type($_FILES['usuario_foto']['tmp_name']) != "image/jpeg" && mime_content_type($_FILES['usuario_foto']['tmp_name']) != "image/png") {
                utilitiesModel::sweetAlert(titulo: "Formato no permitido", texto: "La foto que ha seleccionado es de un formato que no está permitido.");
            }


            # Comprobando que la imagen no supere el peso permitido #
            if (($_FILES['usuario_foto']['size'] / 1024) > 5120) {
                utilitiesModel::sweetAlert(titulo: "Error peso excedido", texto: "La imagen que ha seleccionado supera el límite de peso permitido.");
            }

            /* Cambiando permisos al directorio */
            chmod($img_dir, 0777);

            /* Generando un codigo para la imagen */
            $correlativo = mainModel::ejecutarConsulta("SELECT usuario_id FROM usuario");
            $correlativo = ($correlativo->rowCount()) + 1;

            /* Nombre final de la imagen */
            $foto = utilitiesModel::generarCodigoAleatorio(7, $correlativo);

            /* extencion de las imagenes */
            switch (mime_content_type($_FILES['usuario_foto']['tmp_name'])) {
                case 'image/jpeg':
                    $foto = $foto . ".jpg";
                    break;
                case 'image/png':
                    $foto = $foto . ".png";
                    break;
            }

            /* Moviendo imagen al directorio */
            if (!move_uploaded_file($_FILES['usuario_foto']['tmp_name'], $img_dir . $foto)) {
                utilitiesModel::sweetAlert(texto: "No podemos subir la imagen al sistema en este momento, por favor intente nuevamente.");
            }
        } else {
            if ($genero == "Masculino") {
                $foto = "Avatar_Male.png";
            } else {
                $foto = "Avatar_Female.png";
            }
        }

        $usuario_datos = [
            [
                "campo_nombre" => "usuario_tipo_documento",
                "campo_valor" => $tipo_documento
            ],
            [
                "campo_nombre" => "usuario_numero_documento",
                "campo_valor" => $numero_documento
            ],
            [
                "campo_nombre" => "usuario_nombre",
                "campo_valor" => $nombre
            ],
            [
                "campo_nombre" => "usuario_apellido",
                "campo_valor" => $apellido
            ],
            [
                "campo_nombre" => "usuario_telefono",
                "campo_valor" => $telefono
            ],
            [
                "campo_nombre" => "usuario_genero",
                "campo_valor" => $genero
            ],
            [
                "campo_nombre" => "usuario_cargo",
                "campo_valor" => $cargo
            ],
            [
                "campo_nombre" => "usuario_email",
                "campo_valor" => $email
            ],
            [
                "campo_nombre" => "usuario_usuario",
                "campo_valor" => $usuario
            ],
            [
                "campo_nombre" => "usuario_clave",
                "campo_valor" => $clave
            ],
            [
                "campo_nombre" => "usuario_estado",
                "campo_valor" => $estado
            ],
            [
                "campo_nombre" => "usuario_foto",
                "campo_valor" => $foto
            ]
        ];

        $registrar_usuario = mainModel::guardarDatos("usuario", $usuario_datos);

        if ($registrar_usuario) {

            $registrar_usuario->commit();

            utilitiesModel::sweetAlert(titulo: "$cargo registrado", texto: "El $cargo " . $nombre . " " . $apellido . " se registro con exito", icono: "success", tipo: "limpiar");
        } else {

            $registrar_usuario->rollBack();

            if (is_file($img_dir . $foto)) {
                chmod($img_dir . $foto, 0777);
                unlink($img_dir . $foto);
            }

            utilitiesModel::sweetAlert(texto: "No se pudo registrar el $cargo, por favor intente nuevamente.");
        }
    }


    /*----------  Controlador listar usuarios  ----------*/
    public static function listarUsuarioControlador($pagina, $registros, $url, $busqueda)
    {
        $pagina = validationsModel::limpiarCadena($pagina);
        $registros = validationsModel::limpiarCadena($registros);

        $url = validationsModel::limpiarCadena($url);
        $url = APP_URL . $url . "/";

        $busqueda = validationsModel::limpiarCadena($busqueda);
        $tabla = "";

        $pagina = (isset($pagina) && $pagina > 0) ? (int) $pagina : 1;
        $inicio = ($pagina > 0) ? (($pagina * $registros) - $registros) : 0;

        if (isset($busqueda) && $busqueda != "") {

            $consulta_datos = "SELECT * FROM usuario WHERE ((usuario_id!='1' AND usuario_id!='" . $_SESSION['id'] . "') AND (usuario_nombre LIKE '%$busqueda%' OR usuario_apellido LIKE '%$busqueda%' OR usuario_cargo LIKE '%$busqueda%' OR usuario_usuario LIKE '%$busqueda%')) ORDER BY usuario_nombre ASC LIMIT $inicio,$registros";

            $consulta_total = "SELECT COUNT(usuario_id) FROM usuario WHERE ((usuario_id!='1' AND usuario_id!='" . $_SESSION['id'] . "') AND (usuario_nombre LIKE '%$busqueda%' OR usuario_apellido LIKE '%$busqueda%' OR usuario_cargo LIKE '%$busqueda%' OR usuario_usuario LIKE '%$busqueda%'))";

        } else {

            $consulta_datos = "SELECT * FROM usuario WHERE usuario_id!='" . $_SESSION['id'] . "' AND usuario_id!='1' ORDER BY usuario_nombre ASC LIMIT $inicio,$registros";

            $consulta_total = "SELECT COUNT(usuario_id) FROM usuario WHERE usuario_id!='" . $_SESSION['id'] . "' AND usuario_id!='1'";

        }

        $conexion = mainModel::conectar();

        $datos = $conexion->query($consulta_datos);
        $datos = $datos->fetchAll();

        $total = $conexion->query($consulta_total);
        $total = (int) $total->fetchColumn();

        $Npaginas = ceil($total / $registros);

        /*-- Encabezado de la tabla - Table header --*/
        $tabla .= '<div class="row">';

        if ($total >= 1 && $pagina <= $Npaginas) {
            $contador = $inicio + 1;
            $pag_inicio = $inicio + 1;
            foreach ($datos as $rows) {
                $tabla .= '
						<div class="col-12 col-lg-6 col-xl-4 mb-4">
						    <div class="card card-users">
						      	<div class="card-body">
							        <div class="d-flex justify-content-between align-items-center">
							          <div class="d-flex align-items-center">';

                if (is_file("./app/views/assets/foto/" . $rows['usuario_foto'])) {
                    $tabla .= '<img src="' . APP_URL . 'app/views/assets/foto/' . $rows['usuario_foto'] . '" alt="" style="width: 45px; height: 45px" class="rounded-circle" />';
                } else {
                    $tabla .= '<img src="' . APP_URL . 'app/views/assets/avatar/' . $rows['usuario_foto'] . '" alt="" style="width: 45px; height: 45px" class="rounded-circle" />';
                }

                $tabla .= '<div class="ms-3">
							              <p class="fw-bold mb-1" data-mdb-tooltip-init data-mdb-placement="top" title="' . $rows['usuario_tipo_documento'] . ' ' . $rows['usuario_numero_documento'] . '" >' . $rows['usuario_nombre'] . ' ' . $rows['usuario_apellido'] . ' (' . $rows['usuario_usuario'] . ')</p>
							              <p class="text-muted mb-0"><i class="fa-regular fa-user"></i> &nbsp; ' . $rows['usuario_cargo'] . '</p>
							            </div>
							          </div>';

                if ($rows['usuario_estado'] == "Activa") {
                    $tabla .= '<span class="chip btn-outline-primary" data-mdb-tooltip-init data-mdb-placement="top" title="Cuenta ' . $rows['usuario_estado'] . '" ><i class="fas fa-user-check"></i> &nbsp;' . $rows['usuario_estado'] . '</span>';
                } else {
                    $tabla .= '<span class="chip btn-outline-danger" data-mdb-tooltip-init data-mdb-placement="top" title="Cuenta ' . $rows['usuario_estado'] . '" ><i class="fas fa-user-times"></i> &nbsp;' . $rows['usuario_estado'] . '</span>';
                }

                $tabla .= '</div>
						      	</div>
							    <div class="card-footer border-0 bg-body-tertiary p-2 d-flex justify-content-around" >

							        <a class="btn btn-link m-0 text-success" href="' . APP_URL . 'admin-update/' . utilitiesModel::encryption($rows['usuario_id']) . '/" role="button" data-ripple-color="primary" data-mdb-ripple-init
							          ><i class="fas fa-sync-alt fa-fw"></i> &nbsp; Actualizar
							        </a>
							        <form class="FormularioAjax" action="' . APP_URL . 'app/ajax/userAjax.php" method="POST" >
	                                    <input type="hidden" name="user_module" value="delete">
										<input type="hidden" name="usuario_id" value="' . utilitiesModel::encryption($rows['usuario_id']) . '">
										<button type="submit" class="btn btn-link text-danger"><i class="far fa-trash-alt fa-fw"></i> &nbsp; Eliminar</button>
									</form>
							    </div>
						    </div>
						 </div>
					';
                $contador++;
            }
            $pag_final = $contador - 1;
        } else {
            if ($total >= 1) {
                $tabla .= '
						<p class="text-center lead pt-5 pb-5">
                            <i class="fa-solid fa-repeat fa-5x"></i> <br><br>
							<a href="' . $url . '" class="btn btn-primary btn-sm">
								Haga clic acá para recargar el listado
							</a>
						</p>
					';
            } else {
                $tabla .= '<p class="text-center lead pt-5 pb-5"><i class="fa-solid fa-kiwi-bird fa-5x"></i> <br><br> No hay registros en el sistema</p>';
            }
        }

        $tabla .= '</div>';

        if ($total > 0 && $pagina <= $Npaginas) {
            $tabla .= '<p class="text-end">Mostrando usuarios <strong>' . $pag_inicio . '</strong> al <strong>' . $pag_final . '</strong> de un <strong>total de ' . $total . '</strong></p>';
        }

        /*--Paginacion - Pagination --*/
        if ($total >= 1 && $pagina <= $Npaginas) {
            $tabla .= utilitiesModel::paginadorTablas($pagina, $Npaginas, $url, 7);
        }

        return $tabla;
    }

    /*----------  Controlador eliminar usuario  ----------*/
    public static function eliminarUsuarioControlador()
    {
        # Comprobando privilegios #
        if ($_SESSION['cargo'] != "Administrador") {
            utilitiesModel::sweetAlert(texto: "No tienes los permisos necesarios para realizar esta operación en el sistema.");
        }

        # Limpiando y almacenando datos #
        $id = utilitiesModel::decryption($_POST['usuario_id']);
        $id = validationsModel::limpiarCadena($id);

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $id);

        # Verificando usuario por defecto del sistema #
        if ($id == 1) {
            utilitiesModel::sweetAlert(texto: "No podemos eliminar el usuario principal del sistema.");
        }

        # Verificando usuario en DB #
        $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_id='$id'");
        if ($check_usuario->rowCount() <= 0) {
            utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "No hemos encontrado el usuario en el sistema.");
        } else {
            $datos = $check_usuario->fetch();
        }
        mainModel::desconectar($check_usuario);

        $eliminar_usuario = mainModel::eliminarRegistro("usuario", "usuario_id", $id);

        if ($eliminar_usuario) {

            $eliminar_usuario->commit();

            # Verificando foto del usuario para eliminarla #
            if (is_file("../views/assets/foto/" . $datos['usuario_foto'])) {
                chmod("../views/assets/foto/" . $datos['usuario_foto'], 0777);
                unlink("../views/assets/foto/" . $datos['usuario_foto']);
            }

            utilitiesModel::sweetAlert(titulo: "" . $datos['usuario_cargo'] . " eliminado", texto: "El " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " ha sido eliminado del sistema correctamente", icono: "success", tipo: "recargar");
        } else {

            $eliminar_usuario->rollBack();

            utilitiesModel::sweetAlert(texto: "No hemos podido eliminar el " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " del sistema, por favor intente nuevamente.");
        }
    }


    /*----------  Controlador actualizar usuario  ----------*/
    public static function actualizarUsuarioControlador()
    {
        $id = utilitiesModel::decryption($_POST['usuario_id']);
        $id = validationsModel::limpiarCadena($id);

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $id);

        # Verificando usuario en DB #
        $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_id='$id'");
        if ($check_usuario->rowCount() <= 0) {
            utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "No hemos encontrado el usuario en el sistema.");
        } else {
            $datos = $check_usuario->fetch();
        }
        mainModel::desconectar($check_usuario);

        # Verificando privilegios #
        if ($_SESSION['cargo'] == "Cajero" && $id != $_SESSION['id']) {
            utilitiesModel::sweetAlert(texto: "No puedes realizar esta operacion en el sistema.");
        }

        $login_usuario = validationsModel::limpiarCadena($_POST['login_usuario']);
        $login_clave = validationsModel::limpiarCadena($_POST['login_clave']);

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $login_usuario);
        validationsModel::verificarCampo(campo: $login_clave);

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9]{4,30}", campo: $login_usuario, texto: "Su USUARIO no coincide con el formato solicitado");
        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $login_clave, texto: "Su CLAVE no coincide con el formato solicitado");

        # Verificando cuenta #
        $check_admin = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_usuario='$login_usuario' AND usuario_id='" . $_SESSION['id'] . "'");
        if ($check_admin->rowCount() == 1) {

            $check_admin = $check_admin->fetch();

            if ($check_admin['usuario_usuario'] != $login_usuario || !password_verify($login_clave, $check_admin['usuario_clave'])) {

                utilitiesModel::sweetAlert(texto: "USUARIO o CONTRASEÑA de su cuenta incorrectos.");
            }
        } else {
            utilitiesModel::sweetAlert(texto: "USUARIO o CONTRASEÑA de su cuenta incorrectos.");
        }

        # Limpiando y almacenando datos #
        $tipo_documento = validationsModel::limpiarCadena($_POST['usuario_tipo_documento']);
        $numero_documento = validationsModel::limpiarCadena($_POST['usuario_numero_documento']);
        $nombre = validationsModel::limpiarCadena($_POST['usuario_nombre']);
        $apellido = validationsModel::limpiarCadena($_POST['usuario_apellido']);
        $telefono = validationsModel::limpiarCadena($_POST['usuario_telefono']);
        $genero = validationsModel::limpiarCadena($_POST['usuario_genero']);



        $usuario = validationsModel::limpiarCadena($_POST['usuario_usuario']);
        $email = validationsModel::limpiarCadena($_POST['usuario_email']);
        $clave_1 = validationsModel::limpiarCadena($_POST['usuario_clave_1']);
        $clave_2 = validationsModel::limpiarCadena($_POST['usuario_clave_2']);

        if ($_SESSION['cargo'] == "Administrador") {
            $estado = validationsModel::limpiarCadena($_POST['usuario_estado']);
            $cargo = validationsModel::limpiarCadena($_POST['usuario_cargo']);
        } else {
            $estado = $datos['usuario_estado'];
            $cargo = $datos['usuario_cargo'];

        }

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $nombre);
        validationsModel::verificarCampo(campo: $apellido);
        validationsModel::verificarCampo(campo: $genero);
        validationsModel::verificarCampo(campo: $cargo);
        validationsModel::verificarCampo(campo: $usuario);
        validationsModel::verificarCampo(campo: $estado);

        # Verificando integridad de los datos #
        validationsModel::verificarFormato(filtro: "[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}", campo: $nombre, texto: "El NOMBRE no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{4,40}", campo: $apellido, texto: "El APELLIDO no coincide con el formato solicitado");

        validationsModel::verificarFormato(filtro: "[a-zA-Z0-9]{4,30}", campo: $usuario, texto: "El USUARIO no coincide con el formato solicitado");

        if ($numero_documento != "") {
            validationsModel::verificarFormato(filtro: "[a-zA-Z0-9-]{7,30}", campo: $numero_documento, texto: "El NUMERO DE DOCUMENTO no coincide con el formato solicitado");
        }

        if ($telefono != "") {
            validationsModel::verificarFormato(filtro: "[0-9()+]{8,25}", campo: $telefono, texto: "El TELEFONO no coincide con el formato solicitado");
        }

        if ($email != "") {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                utilitiesModel::sweetAlert(texto: "Ha ingresado un correo electrónico no valido.");
            }
        }

        if ($genero != "Masculino" && $genero != "Femenino") {
            utilitiesModel::sweetAlert(texto: "El genero del usuario no es correcto.");
        }

        if ($cargo != "Administrador" && $cargo != "Cajero") {
            utilitiesModel::sweetAlert(texto: "El cargo del usuario no es correcto.");
        }

        if ($estado != "Activa" && $estado != "Deshabilitada") {
            utilitiesModel::sweetAlert(texto: "El estado de la cuenta no es correcto.");
        }

        if (!in_array($tipo_documento, DOCUMENTOS_USUARIOS)) {
            utilitiesModel::sweetAlert(texto: "El tipo de documento no es correcto.");
        }

        if ($tipo_documento != "Sin documento" && $numero_documento == "") {
            utilitiesModel::sweetAlert(titulo: "Error en documento", texto: "Debe de introducir un numero de documento valido ($tipo_documento).");
        }

        if ($id == 1 && $cargo == "Cajero") {
            utilitiesModel::sweetAlert(titulo: "Error en cargo", texto: "No se puede cambiar el cargo del administrador principal.");
        }

        # Verificando numero de documento en DB #
        if (($tipo_documento != "Sin documento" && $tipo_documento != $datos['usuario_tipo_documento']) || $numero_documento != $datos['usuario_numero_documento']) {
            $check_documento = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_tipo_documento='$tipo_documento' AND usuario_numero_documento='$numero_documento'");
            if ($check_documento->rowCount() >= 1) {
                utilitiesModel::sweetAlert(titulo: "Error en documento", texto: "El tipo y numero de documento que ha ingresado ya se encuentra registrado en el sistema.");
            }
            mainModel::desconectar($check_documento);
        }


        # Verificando usuario en DB #
        if ($usuario != $datos['usuario_usuario']) {
            $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_usuario='$usuario'");
            if ($check_usuario->rowCount() >= 1) {
                utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "El nombre de usuario que ha ingresado ya se encuentra registrado en el sistema.");
            }
            mainModel::desconectar($check_usuario);
        }


        # Verificando contraseñas #
        if ($clave_1 != "" || $clave_2 != "") {

            if ($clave_1 != "") {
                validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $clave_1, texto: "Las CLAVES no coincide con el formato solicitado");
            }

            if ($clave_2 != "") {
                validationsModel::verificarFormato(filtro: "[a-zA-Z0-9$@.-]{7,100}", campo: $clave_2, texto: "Las CLAVES no coincide con el formato solicitado");
            }

            if ($clave_1 != $clave_2) {
                utilitiesModel::sweetAlert(titulo: "Error contraseñas incorrectas", texto: "Las contraseñas que acaba de ingresar no coinciden.");
            } else {
                $clave = password_hash($clave_1, PASSWORD_BCRYPT, ["cost" => 10]);
            }

        } else {
            $clave = $datos['usuario_clave'];
        }


        $usuario_datos = [
            [
                "campo_nombre" => "usuario_tipo_documento",
                "campo_valor" => $tipo_documento
            ],
            [
                "campo_nombre" => "usuario_numero_documento",
                "campo_valor" => $numero_documento
            ],
            [
                "campo_nombre" => "usuario_nombre",
                "campo_valor" => $nombre
            ],
            [
                "campo_nombre" => "usuario_apellido",
                "campo_valor" => $apellido
            ],
            [
                "campo_nombre" => "usuario_telefono",
                "campo_valor" => $telefono
            ],
            [
                "campo_nombre" => "usuario_genero",
                "campo_valor" => $genero
            ],
            [
                "campo_nombre" => "usuario_cargo",
                "campo_valor" => $cargo
            ],
            [
                "campo_nombre" => "usuario_email",
                "campo_valor" => $email
            ],
            [
                "campo_nombre" => "usuario_usuario",
                "campo_valor" => $usuario
            ],
            [
                "campo_nombre" => "usuario_clave",
                "campo_valor" => $clave
            ],
            [
                "campo_nombre" => "usuario_estado",
                "campo_valor" => $estado
            ]
        ];

        $condicion = [
            "condicion_campo" => "usuario_id",
            "condicion_valor" => $id
        ];

        $actualizar_usuario = mainModel::actualizarDatos("usuario", $usuario_datos, $condicion);

        if ($actualizar_usuario) {

            $actualizar_usuario->commit();

            if ($id == $_SESSION['id']) {
                $_SESSION['nombre'] = $nombre;
                $_SESSION['apellido'] = $apellido;
                $_SESSION['usuario'] = $usuario;
            }

            utilitiesModel::sweetAlert(titulo: "$cargo actualizado", texto: "Los datos del $cargo $nombre $apellido se actualizaron correctamente.", icono: "success", tipo: "recargar");
        } else {

            $actualizar_usuario->rollBack();

            utilitiesModel::sweetAlert(texto: "No hemos podido actualizar los datos del " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . ", por favor intente nuevamente.");
        }
    }


    /*----------  Controlador eliminar foto de usuario  ----------*/
    public static function eliminarFotoUsuarioControlador()
    {

        $id = utilitiesModel::decryption($_POST['usuario_id']);
        $id = validationsModel::limpiarCadena($id);

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $id);

        # Verificando usuario en DB #
        $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_id='$id'");
        if ($check_usuario->rowCount() <= 0) {
            utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "No hemos encontrado el usuario en el sistema.");
        } else {
            $datos = $check_usuario->fetch();
        }
        mainModel::desconectar($check_usuario);

        # Verificando privilegios #
        if ($_SESSION['cargo'] == "Cajero" && $id != $_SESSION['id']) {
            utilitiesModel::sweetAlert(texto: "No puedes realizar esta operacion en el sistema.");
        }


        if ($datos['usuario_genero'] == "Masculino") {
            $foto = "Avatar_Male.png";
        } else {
            $foto = "Avatar_Female.png";
        }

        $usuario_datos = [
            [
                "campo_nombre" => "usuario_foto",
                "campo_valor" => $foto
            ]
        ];

        $condicion = [
            "condicion_campo" => "usuario_id",
            "condicion_valor" => $id
        ];

        $actualizar_usuario = mainModel::actualizarDatos("usuario", $usuario_datos, $condicion);

        if ($actualizar_usuario) {

            $actualizar_usuario->commit();

            if ($id == $_SESSION['id']) {
                $_SESSION['foto'] = $foto;
            }

        } else {

            $actualizar_usuario->rollBack();

            utilitiesModel::sweetAlert(texto: "No hemos podido eliminar la foto del " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . ", por favor intente nuevamente.");
        }

        # Directorios de imagenes #
        $img_dir = '../views/assets/foto/';

        if (is_file($img_dir . $datos['usuario_foto'])) {
            chmod($img_dir . $datos['usuario_foto'], 0777);
            unlink($img_dir . $datos['usuario_foto']);
        }

        utilitiesModel::sweetAlert(titulo: "Foto eliminada", texto: "La foto del " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " se elimino correctamente.", icono: "success", tipo: "recargar");

    }


    /*----------  Controlador actualizar foto de usuario  ----------*/
    public static function actualizarFotoUsuarioControlador()
    {

        $id = utilitiesModel::decryption($_POST['usuario_id']);
        $id = validationsModel::limpiarCadena($id);

        # Verificando campos obligatorios #
        validationsModel::verificarCampo(campo: $id);

        # Verificando usuario en DB #
        $check_usuario = mainModel::ejecutarConsulta("SELECT * FROM usuario WHERE usuario_id='$id'");
        if ($check_usuario->rowCount() <= 0) {
            utilitiesModel::sweetAlert(titulo: "Error en usuario", texto: "No hemos encontrado el usuario en el sistema.");
        } else {
            $datos = $check_usuario->fetch();
        }
        mainModel::desconectar($check_usuario);

        # Verificando privilegios #
        if ($_SESSION['cargo'] == "Cajero" && $id != $_SESSION['id']) {
            utilitiesModel::sweetAlert(texto: "No puedes realizar esta operacion en el sistema.");
        }

        # Directorios de imagenes #
        $img_dir = '../views/assets/foto/';

        # Comprobando si se ha seleccionado una imagen #
        if ($_FILES['usuario_foto']['name'] == "" || $_FILES['usuario_foto']['size'] <= 0) {
            utilitiesModel::sweetAlert(texto: "No ha seleccionado una foto o imagen valida.");
        }

        # Comprobando formato de las imagenes #
        if (mime_content_type($_FILES['usuario_foto']['tmp_name']) != "image/jpeg" && mime_content_type($_FILES['usuario_foto']['tmp_name']) != "image/png") {
            utilitiesModel::sweetAlert(titulo: "Formato no permitido", texto: "La foto que ha seleccionado es de un formato que no está permitido.");
        }


        # Comprobando que la imagen no supere el peso permitido #
        if (($_FILES['usuario_foto']['size'] / 1024) > 5120) {
            utilitiesModel::sweetAlert(titulo: "Error peso excedido", texto: "La imagen que ha seleccionado supera el límite de peso permitido.");
        }

        /* Cambiando permisos al directorio */
        chmod($img_dir, 0777);

        /* Nombre final de la imagen */
        $foto = utilitiesModel::generarCodigoAleatorio(7, $id);

        /* extencion de las imagenes */
        switch (mime_content_type($_FILES['usuario_foto']['tmp_name'])) {
            case 'image/jpeg':
                $foto = $foto . ".jpg";
                break;
            case 'image/png':
                $foto = $foto . ".png";
                break;
        }

        /* Moviendo imagen al directorio */
        if (!move_uploaded_file($_FILES['usuario_foto']['tmp_name'], $img_dir . $foto)) {
            utilitiesModel::sweetAlert(texto: "No podemos subir la imagen al sistema en este momento, por favor intente nuevamente.");
        }

        if ($foto != $datos['usuario_foto']) {
            if (is_file($img_dir . $datos['usuario_foto'])) {
                chmod($img_dir . $datos['usuario_foto'], 0777);
                if (!unlink($img_dir . $datos['usuario_foto'])) {
                    utilitiesModel::sweetAlert(texto: "No podemos actualizar la imagen en este momento, por favor intente nuevamente.");
                }
            }
        }

        $usuario_datos = [
            [
                "campo_nombre" => "usuario_foto",
                "campo_valor" => $foto
            ]
        ];

        $condicion = [
            "condicion_campo" => "usuario_id",
            "condicion_valor" => $id
        ];

        $actualizar_usuario = mainModel::actualizarDatos("usuario", $usuario_datos, $condicion);

        if ($actualizar_usuario) {

            $actualizar_usuario->commit();

            if ($id == $_SESSION['id']) {
                $_SESSION['foto'] = $foto;
            }

            utilitiesModel::sweetAlert(titulo: "Foto actualizada", texto: "La foto del " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . " se actualizo correctamente.", icono: "success", tipo: "recargar");

        } else {

            $actualizar_usuario->rollBack();

            utilitiesModel::sweetAlert(texto: "No hemos podido actualizar la foto del " . $datos['usuario_cargo'] . " " . $datos['usuario_nombre'] . " " . $datos['usuario_apellido'] . ", por favor intente nuevamente.");
        }
    }

}