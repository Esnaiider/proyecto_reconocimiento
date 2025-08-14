<?php
date_default_timezone_set('America/Bogota');
include dirname(__FILE__) . '/../general/services.php';
class ModelUsuarios
{
    public static function ingresarUsuario($params)
{
    // Validar campos antes de continuar
    function validar_campo($valor, $tipo, $maxLength = null) {
    if ($tipo === 'text') {
        return is_string($valor) && preg_match('/^[a-zA-Z\s]+$/', $valor);
    }
    if ($tipo === 'number') {
        $esNumero = is_numeric($valor);
        if ($maxLength !== null) {
            return $esNumero && strlen((string)$valor) <= $maxLength;
        }
        return $esNumero;
    }
    return false;
}

// Aquí agregamos que el teléfono tenga máximo 10 dígitos
if (!validar_campo($params['nombre'] ?? '', 'text') ||
    !validar_campo($params['identidad'] ?? '', 'number') ||
    !validar_campo($params['telefono'] ?? '', 'number', 10) ||
    !validar_campo($params['cargo'] ?? '', 'text')) {
    
    return [
        'code' => 400,
        'message' => 'Error: Datos inválidos o manipulados.'
    ];
}

    $nombre = $params['nombre'] ?? '';
    $identidad = $params['identidad'] ?? '';
    $telefono = $params['telefono'] ?? '';
    $cargo = $params['cargo'] ?? '';
    $codigo_empresa = $params['codigo_empresa'] ?? '';
    $imagen = isset($_FILES['imagen']) ? $_FILES['imagen'] : null;

    $nombreImagen = null;

    if ($imagen && $imagen['error'] === 0) {
        $carpetaDestino = __DIR__ . '/../../public/images_user/';

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $nombreOriginal = basename($imagen['name']);
        $rutaDestino = $carpetaDestino . $nombreOriginal;

        if (file_exists($rutaDestino)) {
            $nombreImagen = $nombreOriginal;
        } else {
            if (!move_uploaded_file($imagen['tmp_name'], $rutaDestino)) {
                throw new Exception("Error al guardar la imagen en el servidor");
            }
            $nombreImagen = $nombreOriginal;
        }
    }

    $body = array(
        'nombre' => $nombre,
        'identidad' => $identidad,
        'telefono' => $telefono,
        'cargo' => $cargo,
        'codigo_empresa' => $codigo_empresa,
        'imagen' => $nombreImagen
    );

    $_service = new ServicesAPI();
    $resp = $_service->services_guardar_usuario($body);

    return $resp;
}


    public static function listar_usuarios($params = '')
    {

        if ($params != '') {
            $empresa_id = $params['empresa_id'];
            $nombre_usuario = $params['nombre_usuario'];
            $telefono_usuario = $params['telefono_usuario'];
        } else {
            $empresa_id = '';
            $nombre_usuario = '';
            $telefono_usuario = '';
        }

        $body = array(
            'empresa_id' => $empresa_id,
            'nombre_usuario' => $nombre_usuario,
            'telefono_usuario' => $telefono_usuario,
        );

        $_service = new ServicesAPI();

        
        $resp = $_service->services_consultar_usuario($body);
        return $resp;
    }

    public static function consultar_empresas($nombre)
    {
        $_service = new ServicesAPI();

        $body = array('nombre' => $nombre);

        $resp = $_service->services_consultar_empresas($body);

        return $resp;
    }

    public static function eliminar_usuario($usuario_id)
    {
        $_service = new ServicesAPI();

        $body = array('usuario_id' => $usuario_id);

        
        $resp = $_service->services_eliminar_usuario($body);
        
        return $resp;
    }

    public static function editar_usuario($data)
    {
        // Validar campos antes de continuar
    function validar_campo($valor, $tipo) { if ($tipo == 'text') { return is_string($valor) && preg_match('/^[a-zA-Z\s]+$/', $valor); } if ($tipo == 'number') { return is_numeric($valor); } return false; } if (!validar_campo($data['nombre'] ?? '', 'text') || !validar_campo($data['telefono'] ?? '', 'number') || !validar_campo($data['cargo'] ?? '', 'text')) { return [ 'code' => 400, 'message' => 'Error: Datos inválidos o manipulados.' ]; }
    $usuario_id = $data['usuario_id'];
        $nombre = $data['nombre'];
        $telefono = $data['telefono'];
        $cargo = $data['cargo'];
        $_service = new ServicesAPI();

        $body = array('nombre' => $nombre,
                        'telefono' => $telefono,
                        'cargo' => $cargo,
                        'usuario_id' => $usuario_id);
        $resp = $_service->services_editar_usuario($body);

        return $resp;
    }
}
