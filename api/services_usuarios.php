<?php
// Configuración
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'reconocimiento';
$charset = 'utf8mb4';

$token_secreto = 'a-string-secret-at-least-256-bits-long';

// Conexión DB
try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $conn = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al conectar con la base de datos']);
    exit;
}

// Validar método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// Validar token
$headers = getallheaders();
$jwt = $headers['Authorization'] ?? $headers['authorization'] ?? '';

if (empty($jwt)) {
    http_response_code(401);
    echo json_encode(['error' => 'Token no proporcionado']);
    exit;
}

// Eliminar prefijo "Bearer " si existe
if (stripos($jwt, 'Bearer ') === 0) {
    $jwt = trim(substr($jwt, 7));
}

/*if (!validar_token($jwt, $token_secreto)) {
    http_response_code(401);
    echo json_encode(['error' => 'Token inválido']);
    exit;
}*/

// Leer datos
$data = json_decode(file_get_contents("php://input"), true);
$accion = $_GET['accion'] ?? '';


// Ejecutar acción
switch ($accion) {
    case 'guardar':
        guardar_usuario($data, $conn);
        break;
    case 'consultar':
        consultar_usuarios($data, $conn);
        break;
    case 'consultar_empresas':
        consultar_empresas($data, $conn);
        break;
    case 'eliminar':
        eliminar_usuario($data, $conn);
        break;
    case 'editar':
        editar_usuario($data, $conn);
        break;
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Acción no válida']);
        break;
}

// Funciones

function guardar_usuario($data, $conn)
{
    $nombre = $data['nombre'] ?? '';
    $identidad = $data['identidad'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $cargo = $data['cargo'] ?? '';
    $codigo_empresa = $data['codigo_empresa'] ?? '';
    $imagen = $data['imagen'] ?? null;

    if (!$nombre || !$identidad || !$telefono || !$cargo || !$codigo_empresa) {
        http_response_code(400);
        echo json_encode(['error' => 'Todos los campos son obligatorios']);
        return;
    }

    try {
        // Validar si ya existe un usuario con misma identidad y teléfono
        $sql_check = "SELECT COUNT(*) FROM tabla_usuarios 
                      WHERE identidad = :identidad OR telefono = :telefono";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->execute([
            ':identidad' => $identidad,
            ':telefono' => $telefono
        ]);
        $existe = $stmt_check->fetchColumn();

        if ($existe > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Ya existe un usuario con la misma identidad o teléfono']);
            return;
        }else{

        // Insertar si no existe
        $sql = "INSERT INTO tabla_usuarios 
                (nombre, identidad, telefono, cargo, codigo_empresa, imagen) 
                VALUES (:nombre, :identidad, :telefono, :cargo, :codigo_empresa, :imagen)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':identidad' => $identidad,
            ':telefono' => $telefono,
            ':cargo' => $cargo,
            ':codigo_empresa' => $codigo_empresa,
            ':imagen' => $imagen
        ]);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'id_insertado' => $conn->lastInsertId(),
        ]);
    }

    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Error al guardar el usuario: ' . $e->getMessage()]);
    }
}



function consultar_empresas($data, $conn)
{
    try {
        $sql = "SELECT * FROM empresas";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $datos = $stmt->fetchAll();
        http_response_code(200);
        echo json_encode(['success' => true, 'empresas' => $datos]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Error al consultar empresas']);
    }
}

function consultar_usuarios($data, $conn)
{
    try {
        $params = [];
        $conditions = [];
        $sql = "SELECT * FROM tabla_usuarios WHERE 1 = 1";
        if ($data != '') {
            if (!empty($data['nombre_usuario'])) {
                $conditions[] = "nombre LIKE :nombre";
                $params[':nombre'] = '%' . $data['nombre_usuario'] . '%';
            }
            if (!empty($data['telefono_usuario'])) {
                $conditions[] = "telefono_usuario LIKE :telefono";
                $params[':telefono'] = '%' . $data['telefono_usuario'] . '%';
            }
            if (!empty($data['empresa_id'])) {
                $empresa_id = $data['empresa_id'];
                $conditions[] = "codigo_empresa = :empresa_id";
                $params[':empresa_id'] = $empresa_id;
            }
        }

        if (!empty($conditions)) {
            $sql .= " AND " . implode(" AND ", $conditions);
        }

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $datos = $stmt->fetchAll();
        http_response_code(200);
        echo json_encode(['success' => true, 'tabla_usuarios' => $datos]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Error al consultar usuarios']);
    }
}

function eliminar_usuario($data, $conn)
{
    $id = intval($data['usuario_id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'ID inválido']);
        return;
    }

    try {
        $sql = "DELETE FROM tabla_usuarios WHERE d = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        http_response_code(200);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Error al eliminar el usuario']);
    }
}

function editar_usuario($data, $conn)
{
    $id = intval($data['usuario_id'] ?? 0);
    $nombre = $data['nombre'] ?? '';
    $telefono = $data['telefono'] ?? '';
    $cargo = $data['cargo'] ?? '';
    if ($id <= 0) {
        http_response_code(400);

        echo json_encode(['error' => 'ID inválido']);
        return;
    }

    try {
        // Validar si ya existe un usuario con misma identidad y teléfono
        $sql_check = "SELECT COUNT(*) FROM tabla_usuarios 
                      WHERE telefono = :telefono";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->execute([
            ':telefono' => $telefono
        ]);
        $existe = $stmt_check->fetchColumn();

        if ($existe > 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Ya existe un usuario con la misma identidad o teléfono']);
            return;
        }else{
        $sql = "UPDATE tabla_usuarios SET 
                nombre = :nombre,
                telefono = :telefono, 
                cargo = :cargo
                WHERE d = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':telefono' => $telefono,
            ':cargo' => $cargo,
            ':id' => $id
        ]);
        http_response_code(200);
        echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Error al actualizar el usuario' . $e->getMessage()]);
    }
}
function validar_token($jwt, $clave)
{
    $partes = explode('.', $jwt);
    if (count($partes) !== 3) return false;

    list($header, $payload, $firma) = $partes;

    // Calcular firma esperada
    $valida = hash_hmac('sha256', "$header.$payload", $clave, true);
    $valida_b64 = rtrim(strtr(base64_encode($valida), '+/', '-_'), '=');

    return hash_equals($firma, $valida_b64);
}
