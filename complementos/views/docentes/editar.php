<?php
if (isset($_GET['docente_id'])) {
    try {
        $stmt = $conn->prepare("SELECT * FROM docentes WHERE id = :id");
        $stmt->execute(['id' => $_GET['docente_id']]);
        $docente = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<div class="form-container">
    <h2>Editar Docente</h2>
    <form action="controllers/docentes/editar.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($docente['id']); ?>">
        
        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" 
                   value="<?php echo htmlspecialchars($docente['nombre']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" 
                   value="<?php echo htmlspecialchars($docente['apellido']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" 
                   value="<?php echo htmlspecialchars($docente['dni']); ?>" 
                   required maxlength="8">
        </div>
        <div class="form-group">
            <label for="telefono">Telefono:</label>
            <input type="text" id="telefono" name="telefono" 
                   value="<?php echo htmlspecialchars($docente['telefono']); ?>" 
                   required maxlength="9">
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" 
                   value="<?php echo htmlspecialchars($docente['email']); ?>" required>
        </div>

        <div class="form-group">
            <label for="especialidad">Especialidad:</label>
            <input type="text" id="especialidad" name="especialidad" 
                   value="<?php echo htmlspecialchars($docente['especialidad']); ?>" required>
        </div>
        
        <div class="form-actions">
            <button type="submit">Actualizar</button>
            <a href="?id=docente" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>