<?php
$conexion = new mysqli('localhost', 'root', '', 'tutoria');

if ($conexion->connect_error) {
    die(json_encode(['error' => 'Error de conexión: ' . $conexion->connect_error]));
}

// Recibir los valores del formulario
$nombre = $_GET['nombre'] ?? '';
$apellido_paterno = $_GET['apellido_paterno'] ?? '';
$apellido_materno = $_GET['apellido_materno'] ?? '';
$carrera = $_GET['carrera'] ?? '';
$fecha = $_GET['fecha'] ?? '';
$grupo = $_GET['grupo'] ?? '';
$cuatrimestre = $_GET['cuatrimestre'] ?? '';
$motivo = $_GET['motivo'] ?? '';

// Escapar valores para prevenir inyección SQL
$nombre = $conexion->real_escape_string($nombre);
$apellido_paterno = $conexion->real_escape_string($apellido_paterno);
$apellido_materno = $conexion->real_escape_string($apellido_materno);
$carrera = $conexion->real_escape_string($carrera);
$fecha = $conexion->real_escape_string($fecha);
$grupo = $conexion->real_escape_string($grupo);
$cuatrimestre = $conexion->real_escape_string($cuatrimestre);
$motivo = $conexion->real_escape_string($motivo);

// Construir consulta SQL dinámica
$sql = "SELECT Id_alumno, nombre, apellido_paterno, apellido_materno, carrera, fecha, grupo, cuatrimestre, motivo, punto_relevates_sesion, compromisos_acuerdos FROM alumno WHERE 1";

if (!empty($nombre)) {
    $sql .= " AND nombre LIKE '%$nombre%'";
}
if (!empty($apellido_paterno)) {
    $sql .= " AND apellido_paterno LIKE '%$apellido_paterno%'";
}
if (!empty($apellido_materno)) {
    $sql .= " AND apellido_materno LIKE '%$apellido_materno%'";
}
if (!empty($carrera)) {
    $sql .= " AND carrera LIKE '%$carrera%'";
}
if (!empty($fecha)) {
    $sql .= " AND fecha = '$fecha'";
}
if (!empty($grupo)) {
    $sql .= " AND grupo = '$grupo'";
}
if (!empty($cuatrimestre)) {
    $sql .= " AND cuatrimestre = '$cuatrimestre'";
}
if (!empty($motivo)) {
    $sql .= " AND motivo LIKE '%$motivo%'";
}

$resultado = $conexion->query($sql);

$response = ['data' => [], 'sql' => $sql];
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $rows[] = $fila;
    }
}
echo json_encode([
    'html' => $rows,
    'sql' => $sql
]);

$conexion->close();
?>
