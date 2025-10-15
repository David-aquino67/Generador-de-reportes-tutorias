<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexion = new mysqli('localhost', 'root', '', 'tutoria');

    if ($conexion->connect_error) {
        die('Error de conexión: ' . $conexion->connect_error);
    }

    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $carrera = $_POST['carrera'];
    $grupo = $_POST['grupo'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_salida = $_POST['hora_salida'];
    $motivo = $_POST['motivo'];
    $punto_relevates_sesion = $_POST['punto_relevates_sesion'];
    $compromisos_acuerdos = $_POST['compromisos_acuerdos'];
    $fecha = $_POST['fecha'];
    $cuatrimestre = $_POST['cuatrimestre'];

    $sql = "INSERT INTO alumno (Nombre, Apellido_paterno, Apellido_materno, Carrera, Grupo, Hora_Inicio, Hora_salida, Motivo, Punto_relevates_sesion, Compromisos_acuerdos, Fecha,cuatrimestre)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('ssssssssssss', $nombre, $apellido_paterno, $apellido_materno, $carrera, $grupo, $hora_inicio, $hora_salida, $motivo, $punto_relevates_sesion, $compromisos_acuerdos, $fecha, $cuatrimestre);

    if ($stmt->execute()) {
        echo 'Alumno registrado correctamente.';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
}
?>
