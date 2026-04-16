<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "api_proyecto");

if ($conn->connect_error) {
    die(json_encode(["error" => "Error de conexión"]));
}

$metodo = $_SERVER['REQUEST_METHOD'];

// 👉 GET
if ($metodo === 'GET') {
    $sql = "SELECT u.id, u.nombre, u.edad, r.nombre AS rol
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id";

    $result = $conn->query($sql);
    $datos = [];

    while ($row = $result->fetch_assoc()) {
        $datos[] = $row;
    }

    echo json_encode($datos);
}

// 👉 POST (crear)
if ($metodo === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!$input) {
        echo json_encode(["error" => "No llegaron datos"]);
        exit;
    }

    $nombre = $input['nombre'];
    $edad = $input['edad'];
    $id_rol = $input['id_rol'];

    $sql = "INSERT INTO usuarios (nombre, edad, id_rol)
            VALUES ('$nombre', '$edad', '$id_rol')";

    echo $conn->query($sql)
        ? json_encode(["mensaje" => "Usuario agregado"])
        : json_encode(["error" => $conn->error]);
}

// 👉 PUT (editar)
if ($metodo === 'PUT') {
    $raw = file_get_contents("php://input");
    $input = json_decode($raw, true);

    if (!$input) {
        echo json_encode(["error" => "No llegaron datos PUT", "raw" => $raw]);
        exit;
    }

    $id = $input['id'];
    $nombre = $input['nombre'];
    $edad = $input['edad'];

    $sql = "UPDATE usuarios 
            SET nombre='$nombre', edad='$edad' 
            WHERE id=$id";

    echo $conn->query($sql)
        ? json_encode(["mensaje" => "Actualizado"])
        : json_encode(["error" => $conn->error]);
}

// 👉 DELETE (eliminar)
if ($metodo === 'DELETE') {
    $raw = file_get_contents("php://input");
    $input = json_decode($raw, true);

    if (!$input) {
        echo json_encode(["error" => "No llegaron datos DELETE", "raw" => $raw]);
        exit;
    }

    $id = $input['id'];

    $sql = "DELETE FROM usuarios WHERE id=$id";

    echo $conn->query($sql)
        ? json_encode(["mensaje" => "Eliminado"])
        : json_encode(["error" => $conn->error]);
}
