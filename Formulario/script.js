$(document).ready(function () {
    $('#alumnoForm').submit(function (e) {
        e.preventDefault(); // Detener el envío predeterminado del formulario

        let isValid = true; // Bandera para determinar si todos los campos son válidos

        // Validar todos los campos que no deben estar vacíos
        $('#alumnoForm input, #alumnoForm textarea, #alumnoForm select').each(function () {
            const valor = $(this).val().trim();
            if (valor === '') {
                $(this).addClass('is-invalid'); // Agregar clase de error
                isValid = false;
            } else {
                $(this).removeClass('is-invalid'); // Remover clase de error si es válido
            }
        });

        // Validar Nombre
        const nombre = $('#nombre').val();
        if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(nombre)) {
            $('#nombre').addClass('is-invalid');
            isValid = false;
        } else {
            $('#nombre').removeClass('is-invalid');
        }

        // Validar Apellido Paterno
        const apellidoPaterno = $('#apellido_paterno').val();
        if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellidoPaterno)) {
            $('#apellido_paterno').addClass('is-invalid');
            isValid = false;
        } else {
            $('#apellido_paterno').removeClass('is-invalid');
        }

        // Validar Apellido Materno
        const apellidoMaterno = $('#apellido_materno').val();
        if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(apellidoMaterno)) {
            $('#apellido_materno').addClass('is-invalid');
            isValid = false;
        } else {
            $('#apellido_materno').removeClass('is-invalid');
        }

        // Validar Carrera
        const carrera = $('#carrera').val();
        if (carrera === '') {
            $('#carrera').addClass('is-invalid'); // Mostrar mensaje de error
            isValid = false;
        } else {
            $('#carrera').removeClass('is-invalid'); // Remover error si está válido
        }


        // Validar Grupo
        const grupo = $('#grupo').val();
        if (!/^\d+$/.test(grupo)) {
            $('#grupo').addClass('is-invalid');
            isValid = false;
        } else {
            $('#grupo').removeClass('is-invalid');
        }

        // Validar Cuatrimestre
        const cuatrimestre = $('#cuatrimestre').val();
        if (!/^\d+$/.test(cuatrimestre)) {
            $('#cuatrimestre').addClass('is-invalid');
            isValid = false;
        } else {
            $('#cuatrimestre').removeClass('is-invalid');
        }

        // Validar Puntos Relevantes
        const puntosRelevantes = $('#punto_relevates_sesion').val();
        if (puntosRelevantes.trim() === '') {
            $('#punto_relevates_sesion').addClass('is-invalid');
            isValid = false;
        } else {
            $('#punto_relevates_sesion').removeClass('is-invalid');
        }

        // Validar Compromisos y Acuerdos
        const compromisosAcuerdos = $('#compromisos_acuerdos').val();
        if (compromisosAcuerdos.trim() === '') {
            $('#compromisos_acuerdos').addClass('is-invalid');
            isValid = false;
        } else {
            $('#compromisos_acuerdos').removeClass('is-invalid');
        }

        // Si hay errores, detener el envío
        if (!isValid) {
            return; // No continuar si hay errores en la validación
        }

        // Si todo es válido, enviar los datos al servidor
        $.ajax({
            url: 'insertar_alumno.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function (response) {
                if (response.trim() === 'Alumno registrado correctamente.') {
                    alert(response); // Mostrar mensaje de éxito
                    $('#alumnoForm')[0].reset(); // Limpiar formulario
                    $('.is-invalid').removeClass('is-invalid'); // Remover estados de error
                } else {
                    alert(response); // Mostrar el mensaje de error del servidor
                }
            },
            error: function () {
                alert('Hubo un error al intentar registrar al alumno.');
            }
        });
    });
});
