<?php
class ControllerUsuarios{
    public static function validateInputs($params){

        $retorno = array(
            'res' => true,
            'mensaje' => 'Validación exitosa'
        );

        $telefono_usuario = $params['telefono_usuario'];
        $action = $params['action'];
        
        if ($action == 'ingresarUsuario') {
            $sql = "SELECT telefono_usuario FROM tabla_usuarios WHERE telefono_usuario = ?";
            $params_sql = [$telefono_usuario];
            $result = select($sql, $params_sql);    
            if (is_array($result) && count($result) > 0) {
                return [
                    'res' => false,
                    'mensaje' => "El telefono '$telefono_usuario' ya se encuentrá en sistema."
                ];
            }
        }

        if ($params['nombre_usuario'] == "") {
            return [
                'res' => false,
                'mensaje' => "El nombre del contacto debe ser ingresado."
            ];
        }

        if (!is_numeric($params['ident_usuario'])) {
            return [
                'res' => false,
                'mensaje' => "La identificación debe ser numérico."
            ];
        }

        if (!filter_var($params['contacto_correo'], FILTER_VALIDATE_EMAIL)) {
            return [
                'res' => false,
                'mensaje' => "El correo electrónico no es válido."
            ];
        }

        if (!is_numeric($params['telefono_usuario'])) {
            return [
                'res' => false,
                'mensaje' => "El teléfono debe ser numérico."
            ];
        }
        
        return $retorno;
    }
}