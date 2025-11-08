<div class="form-container" style="max-width: 600px; margin: 50px auto 0; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: #333; font-size: 24px; margin-bottom: 20px;">Nuevo Docente</h2>
    <form action="controllers/docentes/crear.php" id="profesorForm" method="POST">
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="nombre" style="display: block; font-size: 16px; margin-bottom: 5px;">Nombre:</label>
            <input type="text" id="nombre" name="nombre" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="apellido" style="display: block; font-size: 16px; margin-bottom: 5px;">Apellido:</label>
            <input type="text" id="apellido" name="apellido" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="dni" style="display: block; font-size: 16px; margin-bottom: 5px;">DNI:</label>
            <input type="text" id="dni" name="dni" required maxlength="8" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="telefono" style="display: block; font-size: 16px; margin-bottom: 5px;">Telefono:</label>
            <input type="text" id="telefono" name="telefono" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="email" style="display: block; font-size: 16px; margin-bottom: 5px;">Email:</label>
            <input type="email" id="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label for="especialidad" style="display: block; font-size: 16px; margin-bottom: 5px;">Especialidad:</label>
            <input type="text" id="especialidad" name="especialidad" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div class="form-actions" style="text-align: center;">
            <button type="submit" style="background-color: #ea9ab2; color: white; padding: 10px 20px; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Guardar</button>
            <a href="?id=docente" class="btn-cancel" style="margin-left: 10px; padding: 10px 20px; background-color: #ddd; color: #333; text-decoration: none; border-radius: 4px; font-size: 16px;">Cancelar</a>
        </div>
    </form>
</div>



<script>
document.getElementById('profesorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('controllers/docentes/crear.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Limpia el formulario
            this.reset();
            
            // Muestra mensaje de éxito
            alert('Profesor agregado correctamente');
            
            // Opcional: Actualiza la lista de profesores si la tienes en la página
            // actualizarListaProfesores();
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(error => {
        alert('Error al procesar la solicitud');
        console.error('Error:', error);
    });
});
</script>