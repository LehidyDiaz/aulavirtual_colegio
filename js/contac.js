$(document).ready(function() {
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        // Verificar qué datos se están enviando
        var formData = $(this).serialize();
        console.log('Datos del formulario:', formData);
        
        $.ajax({
            type: 'POST',
            url: 'procesar_contacto.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('Respuesta del servidor:', response); // Agregar este log
                if(response.status === 'success') {
                    alert(response.message);
                    $('#contactForm')[0].reset();
                    $('#exampleModal').modal('hide');
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', xhr.responseText); // Agregar este log
                alert('Error al procesar la solicitud');
            }
        });
    });
});