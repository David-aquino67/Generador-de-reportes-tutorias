<?php
require __DIR__ . '/../libs/fpdf.php';

$conexion = new mysqli('localhost', 'root', '', 'tutoria');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

$Id_alumno = $_GET['Id_alumno'] ?? 0;
$Id_alumno = (int)$Id_alumno;

$sql = "SELECT * FROM alumno WHERE Id_alumno = $Id_alumno";
$resultado = $conexion->query($sql);
if (!$resultado) {
    echo json_encode([
        'error' => 'Error en la consulta SQL',
        'sql' => $sql,
        'errorInfo' => $conexion->error
    ]);
    exit;
}

if ($resultado->num_rows > 0) {
    $alumno = $resultado->fetch_assoc();

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);

    // Encabezado de la institución
    $pdf->Image(__DIR__ . '/../img/logo.jpg', 10, 8, 30);// Asegúrate de tener el logo en esta ruta
    $pdf->Cell(190, 10, 'UNIVERSIDAD TECNOLOGICA DE NAYARIT', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(190, 10, 'CONTROL Y SEGUIMIENTO DE TUTORIAS INDIVIDUALES', 0, 1, 'C');
    $pdf->Ln(5);

    // Datos generales del alumno
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(40, 10, 'CARRERA:', 1, 0, 'L');
    $pdf->Cell(80, 10, $alumno['Carrera'], 1, 0, 'L');
    $pdf->Cell(30, 10, 'GRUPO:', 1, 0, 'L');
    $pdf->Cell(40, 10, $alumno['Grupo'], 1, 1, 'L');
    $pdf->Cell(30, 10, 'CUATRIMESTRE:', 1, 0, 'L');
    $pdf->Cell(40, 10, $alumno['cuatrimestre'], 1, 1, 'L');

    $pdf->Cell(40, 10, 'NOMBRE DEL ALUMNO:', 1, 0, 'L');
    $pdf->Cell(150, 10, "{$alumno['Nombre']} {$alumno['Apellido_paterno']} {$alumno['Apellido_materno']}", 1, 1, 'L');

    $pdf->Cell(40, 10, 'FECHA:', 1, 0, 'L');
    $pdf->Cell(80, 10, $alumno['Fecha'], 1, 0, 'L');
    $pdf->Cell(30, 10, 'HR. INICIO:', 1, 0, 'L');
    $pdf->Cell(40, 10, $alumno['Hora_Inicio'], 1, 1, 'L');

    $pdf->Cell(40, 10, '', 1, 0, 'L');
    $pdf->Cell(80, 10, '', 1, 0, 'L');
    $pdf->Cell(30, 10, 'HR. SALIDA:', 1, 0, 'L');
    $pdf->Cell(40, 10, $alumno['Hora_salida'], 1, 1, 'L');

    $pdf->Ln(5);

    // Motivo de la tutoría
    $pdf->Cell(0, 10, 'MOTIVO DE LA TUTORIA:', 1, 1, 'L');
    $pdf->Cell(0, 10, $alumno['Motivo'], 1, 1, 'L');

    $pdf->Ln(5);

    // Puntos relevantes de la sesión
    $pdf->Cell(0, 10, 'PUNTOS RELEVANTES DE LA SESION:', 1, 1, 'L');
    $pdf->MultiCell(0, 10, $alumno['Punto_relevates_sesion'], 1, 'L');

    $pdf->Ln(5);

    // Compromisos y acuerdos
    $pdf->Cell(0, 10, 'COMPROMISOS Y ACUERDOS:', 1, 1, 'L');
    $pdf->MultiCell(0, 10, $alumno['Compromisos_acuerdos'], 1, 'L');

    // Pie de página con el código del documento
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(0, 10, 'R07-M01-01', 0, 0, 'R');

    // Espacio para Firmas
    $pdf->Ln(10); // Espacio extra antes de las firmas
    $pdf->SetFont('Arial', '', 10);

// Firma del alumno
    $pdf->Cell(95, 10, 'Firma del Alumno:', 0, 0, 'C');
    $pdf->Cell(95, 10, 'Firma del Tutor:Juan Carlos Aquino Hernandez', 0, 1, 'C');

// Líneas para firmar
    $pdf->Line(20, $pdf->GetY() + 5, 105, $pdf->GetY() + 5); // Línea de firma del alumno
    $pdf->Line(115, $pdf->GetY() + 5, 200, $pdf->GetY() + 5); // Línea de firma del tutor

// Espacio para separar
    $pdf->Ln(10);

// Salida del PDF
    $pdf->Output();

} else {
    die("Alumno no encontrado.");
}

$conexion->close();
?>
