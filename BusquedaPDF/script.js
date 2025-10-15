$(document).ready(function () {
    let consultaSQL = '';

    // Evento para buscar alumnos
    $('#buscarAlumnoForm').submit(function (e) {
        e.preventDefault();

        const datosBusqueda = {
            nombre: $('#nombre').val(),
            apellido_paterno: $('#apellido_paterno').val(),
            apellido_materno: $('#apellido_materno').val(),
            carrera: $('#carrera').val(),
            fecha: $('#fecha').val(),
            grupo:$('#grupo').val(),
            cuatrimestre:$('#cuatrimestre').val(),
            motivo:$('#motivo').val()
        };

        $.ajax({
            url: 'buscar_alumno.php',
            type: 'GET',
            data: datosBusqueda,
            dataType: 'json', // Respuesta JSON
            success: function (response) {
                let html = '';
                if (response.html && response.html.length > 0) {
                    response.html.forEach(function (alumno) {
                        html += `
                <tr>
                    <td>${alumno.nombre}</td>
                    <td>${alumno.apellido_paterno} ${alumno.apellido_materno}</td>
                    <td>${alumno.fecha}</td>
                    <td>${alumno.carrera}</td>
                    <td>${alumno.grupo}</td>
                    <td>${alumno.cuatrimestre}</td>
                    <td>${alumno.motivo}</td>
                    <td>${alumno.punto_relevates_sesion}</td>
                    <td>${alumno.compromisos_acuerdos}</td>                      
                    <td>
                        <a href='generarpdf.php?Id_alumno=${alumno.Id_alumno}' class='btn btn-success btn-sm'>Generar PDF</a>
                    </td>
                </tr>`;
                    });
                } else {
                    html = "<tr><td colspan='8' class='text-center'>No se encontraron resultados.</td></tr>";
                }
                $('#tablaResultados').html(html);
                consultaSQL = response.sql || ''; // Guarda la consulta SQL actual
            },
            error: function () {
                alert('Error al realizar la búsqueda.');
            }
        });
    });

    // Evento para exportar a Excel
    $('#exportarExcel').click(function () {
        if (consultaSQL) {
            // Crear un formulario dinámico y enviarlo al servidor
            const form = $('<form method="POST" action="exportar_excel.php">');
            form.append($('<input type="hidden" name="sql">').val(consultaSQL));
            $('body').append(form);
            form.submit();
            form.remove();
        } else {
            alert('No hay resultados para exportar.');
        }
    });
});
