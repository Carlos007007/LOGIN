<?php

namespace app\models;

class utilitiesModel
{
    /*---------- Alerta simple ----------*/
    public static function sweetAlert($titulo = "Ocurrió un error inesperado", $texto = "El campo no coincide con el formato solicitado", $tema = "dark", $icono = "error", $tipo = "simple")
    {
        $alerta = [
            "tipo" => $tipo,
            "tema" => $tema,
            "titulo" => $titulo,
            "texto" => $texto,
            "icono" => $icono
        ];
        echo json_encode($alerta);
        exit();
    }


    /*---------- Paginador de tablas ----------*/
    public static function paginadorTablas($pagina, $numeroPaginas, $url, $botones)
    {
        $tabla = '<nav aria-label="pagination"><ul class="pagination justify-content-center">';

        if ($pagina <= 1) {
            $tabla .= '
            <li class="page-item">
                <a class="page-link is-disabled" disabled ><i class="fas fa-arrow-alt-circle-left"></i> &nbsp; Anterior</a>
            </li>
	            ';
        } else {
            $tabla .= '
            <li class="page-item">
                <a class="page-link" href="' . $url . ($pagina - 1) . '/"><i class="fas fa-arrow-alt-circle-left"></i> &nbsp; Anterior</a>
            </li>   
	            
	        <li class="page-item" >
                <a class="page-link" href="' . $url . '1/" data-mdb-tooltip-init data-mdb-placement="top" title="Primera pagina" ><i class="fa-solid fa-angles-left"></i></a>
            </li>

            <li class="page-item" >
                <a class="page-link is-disabled" disabled ><i class="fa-solid fa-ellipsis"></i></a>
            </li>
            ';
        }


        $ci = 0;
        for ($i = $pagina; $i <= $numeroPaginas; $i++) {

            if ($ci >= $botones) {
                break;
            }

            if ($pagina == $i) {
                $tabla .= '<li class="page-item active" ><a class="page-link" href="' . $url . $i . '/">' . $i . '</a></li>';
            } else {
                $tabla .= '<li class="page-item" ><a class="page-link" href="' . $url . $i . '/">' . $i . '</a></li>';
            }

            $ci++;
        }


        if ($pagina == $numeroPaginas) {
            $tabla .= '
            <li class="page-item">
                <a class="page-link is-disabled" disabled >Siguiente &nbsp; <i class="fas fa-arrow-alt-circle-right"></i></a>
            </li> 
	        ';
        } else {
            $tabla .= '

                <li class="page-item" >
                    <a class="page-link is-disabled" disabled ><i class="fa-solid fa-ellipsis"></i></a>
                </li>

                <li class="page-item" >
                    <a class="page-link" href="' . $url . $numeroPaginas . '/" data-mdb-tooltip-init data-mdb-placement="top" title="Ultima pagina" ><i class="fa-solid fa-angles-right"></i></a>
                </li>
	            
                <li class="page-item">
                    <a class="page-link" href="' . $url . ($pagina + 1) . '/">Siguiente &nbsp; <i class="fas fa-arrow-alt-circle-right"></i></a>
                </li> 
	            ';
        }

        $tabla .= '</ul></nav>';
        return $tabla;
    }


    /*----------  Funcion generar select ----------*/
    public static function generarSelect($datos, $campo_db)
    {
        $check_select = '';
        $text_select = '';
        $count_select = 1;
        $select = '';
        foreach ($datos as $row) {

            if ($campo_db == $row) {
                $check_select = 'selected=""';
                $text_select = ' (Actual)';
            }

            $select .= '<option value="' . $row . '" ' . $check_select . '>' . $count_select . ' - ' . $row . $text_select . '</option>';

            $check_select = '';
            $text_select = '';
            $count_select++;
        }
        return $select;
    }


    /*----------  Funcion generar codigos aleatorios  ----------*/
    public static function generarCodigoAleatorio($longitud, $correlativo)
    {
        $codigo = "";
        $caracter = "Letra";
        for ($i = 1; $i <= $longitud; $i++) {
            if ($caracter == "Letra") {
                $letra_aleatoria = chr(rand(ord("a"), ord("z")));
                $letra_aleatoria = strtoupper($letra_aleatoria);
                $codigo .= $letra_aleatoria;
                $caracter = "Numero";
            } else {
                $numero_aleatorio = rand(0, 9);
                $codigo .= $numero_aleatorio;
                $caracter = "Letra";
            }
        }
        return $codigo . "-" . $correlativo;
    }


    /*----------  Limitar cadenas de texto  ----------*/
    public static function limitarCadena($cadena, $limite, $sufijo)
    {
        if (strlen($cadena) > $limite) {
            return substr($cadena, 0, $limite) . $sufijo;
        } else {
            return $cadena;
        }
    }


    /*---------- Funcion obtener nombre de mes ----------*/
    public static function obtenerNombreMes($mes)
    {
        switch ($mes) {
            case 1:
                $nombre_mes = "enero";
                break;
            case 2:
                $nombre_mes = "febrero";
                break;
            case 3:
                $nombre_mes = "marzo";
                break;
            case 4:
                $nombre_mes = "abril";
                break;
            case 5:
                $nombre_mes = "mayo";
                break;
            case 6:
                $nombre_mes = "junio";
                break;
            case 7:
                $nombre_mes = "julio";
                break;
            case 8:
                $nombre_mes = "agosto";
                break;
            case 9:
                $nombre_mes = "septiembre";
                break;
            case 10:
                $nombre_mes = "octubre";
                break;
            case 11:
                $nombre_mes = "noviembre";
                break;
            case 12:
                $nombre_mes = "diciembre";
                break;
            default:
                $nombre_mes = "No definido";
                break;
        }
        return $nombre_mes;
    }


    /*----------  Funcion encriptar cadenas ----------*/
    public static function encryption($string)
    {
        $output = FALSE;
        $key = hash('sha256', '$LOG@2026');
        $iv = substr(hash('sha256', '113921'), 0, 16);
        $output = openssl_encrypt($string, "AES-256-CBC", $key, 0, $iv);
        $output = base64_encode($output);
        return $output;
    }


    /*----------  Funcion desencriptar cadenas ----------*/
    public static function decryption($string)
    {
        $key = hash('sha256', '$LOG@2026');
        $iv = substr(hash('sha256', '113921'), 0, 16);
        $output = openssl_decrypt(base64_decode($string), "AES-256-CBC", $key, 0, $iv);
        return $output;
    }
}