<?php
// views/galeria/galeria.php
require_once __DIR__ . '/../../config/db.php';

// Función para obtener las imágenes
function obtenerImagenes() {
    global $conn;
    try {
        $query = "SELECT * FROM galeria ORDER BY fecha_creacion DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener imágenes: " . $e->getMessage());
        return [];
    }
}

// Procesar el formulario de subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $imagen = $_FILES['imagen'];
    
    try {
        // Ruta absoluta para guardar las imágenes
        $directorio_destino = $_SERVER['DOCUMENT_ROOT'] . '/COL/uploads/galeria/';
        
        // Crear el directorio si no existe
        if (!file_exists($directorio_destino)) {
            mkdir($directorio_destino, 0755, true);
        }
        
        // Validaciones
        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($imagen['type'], $tipos_permitidos)) {
            throw new Exception('Tipo de archivo no permitido');
        }
        
        if ($imagen['size'] > 5000000) { // 5MB
            throw new Exception('El archivo es demasiado grande');
        }
        
        // Generar nombre único para la imagen
        $extension = pathinfo($imagen['name'], PATHINFO_EXTENSION);
        $nombre_archivo = uniqid() . '.' . $extension;
        $ruta_completa = $directorio_destino . $nombre_archivo;
        
        if (move_uploaded_file($imagen['tmp_name'], $ruta_completa)) {
            // Ruta relativa para la base de datos
            $ruta_relativa = '/COL/uploads/galeria/' . $nombre_archivo;
            
            // Guardar en la base de datos
            $query = "INSERT INTO galeria (titulo, descripcion, ruta_imagen, fecha_creacion) 
                     VALUES (:titulo, :descripcion, :ruta_imagen, NOW())";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                ':titulo' => $titulo,
                ':descripcion' => $descripcion,
                ':ruta_imagen' => $ruta_relativa
            ]);
            
            header("Location: ?id=galeria&message=success");
            exit;
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Obtener las imágenes
$imagenes = obtenerImagenes();
?>

<div class="galeria-admin container py-5">
    <div class="header-section mb-4">
        <h2 class="text-center text-primary text-uppercase" style="font-size: 1.5rem;">GESTIÓN DE GALERÍA</h2>
    </div>

    <!-- Formulario de subida -->
    <div class="upload-section bg-white shadow-sm p-4 rounded">
        <h3 class="text-center mb-4">Subir Nueva Imagen</h3>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="?id=galeria&action=imagen" method="POST" enctype="multipart/form-data" class="upload-form">
            <div class="form-group mb-3">
                <label for="titulo" class="font-weight-bold">Título:</label>
                <input type="text" id="titulo" name="titulo" class="form-control rounded-pill shadow-sm">
            </div>
            
            <div class="form-group mb-3">
                <label for="descripcion" class="font-weight-bold">Descripción:</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="form-control rounded-pill shadow-sm"></textarea>
            </div>

            <div class="form-group mb-3">
                <label for="categoria" class="font-weight-bold">Categoría:</label>
                <select name="categoria" id="categoria" class="form-control rounded-pill shadow-sm" required>
                    <option value="educación">Educación</option>
                    <option value="evento">Evento</option>
                    <option value="arte">Arte</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label for="imagen" class="font-weight-bold">Seleccionar Imagen:</label>
                <input type="file" id="imagen" name="imagen" accept="image/*" class="form-control rounded-pill shadow-sm" required>
                <small class="form-text text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 5MB</small>
            </div>
            
            <button type="submit" class="btn btn-pink w-100 rounded-pill" style="font-size: 0.875rem !important;">Subir Imagen</button>
        </form>
    </div>

    <!-- Galería de imágenes -->
    <div class="gallery-grid mt-5">
        <?php if (empty($imagenes)): ?>
            <p>No hay imágenes en la galería.</p>
        <?php else: ?>
            <?php foreach ($imagenes as $imagen): ?>
                <div class="gallery-item rounded shadow-sm bg-white overflow-hidden">
                    <img src="<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>" 
                         alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" 
                         class="img-fluid">
                    <div class="gallery-info p-3">
                        <h4 class="h5"><?php echo htmlspecialchars($imagen['titulo']); ?></h4>
                        <p><?php echo htmlspecialchars($imagen['descripcion']); ?></p>
                        <div class="actions">
                            <a href="?id=galeria&action=eliminar&imagen_id=<?php echo $imagen['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('¿Está seguro de eliminar esta imagen?')">
                                Eliminar
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .btn-pink {
        background-color: #ea9ab2;
        color: white;
        border: none;
        font-size: 0.875rem;
    }

    .btn-pink:hover {
        background-color: #e0849c;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .gallery-item img {
        height: 200px;
        object-fit: cover;
    }

    .gallery-info h4 {
        color: #333;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

  .upload-section {
    background-color: #ffffff;
    padding: 20px !important; /* Aumenté un poco el padding para mayor confort */
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    max-width: 600px; /* Limita el ancho máximo */
    margin: 0 auto; /* Centra el formulario horizontalmente */
}

    .upload-form .form-group {
        margin-bottom: 1.5rem;
    }

    .upload-form label {
        font-size: 1rem;
        color: #333;
    }

    .upload-form input, .upload-form select, .upload-form textarea {
        border-radius: 15px;
        padding: 10px 15px;
        border: 1px solid #ddd;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.05);
    }

    .upload-form input[type="file"] {
        padding: 10px 0;
    }

    .form-text {
        font-size: 0.9rem;
        color: #6c757d;
    }

    .upload-form button {
        font-size: 0.875rem !important;
        background-color: #ea9ab2;
        color: white;
        border-radius: 25px;
        padding: 10px;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
    }

    .upload-form button:hover {
        background-color: #e0849c;
    }
    
    
    .text-primary {
    --bs-text-opacity: 1;
    color: #ea9ab2 !important;
    font-weight: bold;
    font-size: 40px !important;
}
    
    
    
    
    
    
    
</style>
