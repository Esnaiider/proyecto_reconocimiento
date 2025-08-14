<?php

include_once 'model.php';
include_once 'controller.php';
include_once 'view.php';

$action = $_POST['action'];

if ($action == 'ingresarUsuario') {
    $resp = ModelUsuarios::ingresarUsuario($_POST);
    if ($resp['http_code'] == 200) {
        $res = array('code' => $resp['http_code'], 'message' => 'Usuario agregado exitosamente.');
    } else {
        $res = array('code' => $resp['http_code'], 'message' => 'Error al agregar el usuario.' . $resp['message']);
    }

    $result = json_encode($res);
}

if ($action == 'eliminarUsuario') {
    $resp = ModelUsuarios::eliminar_usuario($_POST['usuario_id']);
    if ($resp['http_code'] == 200) {
        $res = array('code' => $resp['http_code'], 'message' => 'Usuario eliminado exitosamente.');
    } else {
        $res = array('code' => $resp['http_code'], 'message' => 'Error al eliminar el usuario.' . $resp['message']);
    }

    $result = json_encode($res);
}

if ($action == 'filtrarContactos') {
    $resp = ModelUsuarios::listar_usuarios($_POST);
    if ($resp) {
        $res = array('code' => '200', 'message' => 'Contacto filtrado exitosamente.', 'html' => $resp);
    } else {
        $res = array('code' => '501', 'message' => 'Error al filtrar los contactos.');
    }

    $result = json_encode($res);
}
if ($action == 'editarUsuario') {
    $resp = ModelUsuarios::editar_usuario($_POST);
    if ($resp['http_code'] == 200) {
        $res = array('code' => $resp['http_code'], 'message' => 'Usuario editado exitosamente.');
    } else {
        $res = array('code' => $resp['http_code'], 'message' => 'Error al editar el usuario.' . $resp['message']);
    }

    $result = json_encode($res);
}

if ($action == 'traer_usuarios_por_empresa') {
    $data = $_POST;
    $resp = ModelUsuarios::listar_usuarios($data)['data']['tabla_usuarios'];
    $usuarios_by_name = array();
    foreach ($resp as $key => $value) {
        $usuario_nombre = $value['nombre'];
        $usuarios_by_name[] = $usuario_nombre;
    }

    $usuarios = $usuarios_by_name;
    $count_user = count($resp);

    if ($resp) {
        $res = array('code' => '200', 'message' => 'Usuario cargado exitosamente.', 'labels' => $usuarios, 'totalUsers' => $count_user);
    } else {
        $res = array('code' => '501', 'message' => 'Error al editar el contacto.');
    }

    $result = json_encode($res);
}

if ($action == 'obtener_imagen_usuario') {
    $data = $_POST;
    $resp = ModelUsuarios::listar_usuarios($data)['data']['tabla_usuarios'][0]['imagen'];
    if ($resp) {
        $res = array('code' => '200', 'message' => 'imagen cargada exitosamente.', 'imagen' => $resp);
    } else {
        $res = array('code' => '501', 'message' => 'Error al obtener la imagen del usuario.');
    }

    $result = json_encode($res);
}

echo $result;
