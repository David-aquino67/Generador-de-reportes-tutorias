<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=tutoria.xls");
header("Pragma: no-cache");
header("Expires: 0");

$conexion = new mysqli('localhost', 'root', '', 'tutoria');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

// Recibir la consulta SQL desde el formulario
$sql = $_POST['sql'] ?? '';

if (empty($sql)) {
    die("No hay datos para exportar.");
}

// Ejecutar la consulta
$resultado = $conexion->query($sql);

// Generar archivo Excel
if ($resultado->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Carrera</th>
            <th>Grupo</th>
            <th>Cuatrimestre</th>
            <th>Motivo</th>
            <th>Puntos Relevantes</th>
            <th>Compromisos y acuerdos</th>
            <th>Fecha</th>
          </tr>";

    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
               <td>{$fila['nombre']}</td>
            <td>{$fila['apellido_paterno']}</td>
            <td>{$fila['apellido_materno']}</td>
            <td>{$fila['fecha']}</td>
            <td>{$fila['carrera']}</td>
            <td>{$fila['grupo']}</td>
            <td>{$fila['cuatrimestre']}</td>
            <td>{$fila['motivo']}</td>
            <td>{$fila['punto_relevates_sesion']}</td>
            <td>{$fila['compromisos_acuerdos']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No se encontraron registros.";
}

$conexion->close();
?>
