<?php
require_once dirname(__FILE__) . '/../../config/db.php';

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

function subirImagen($titulo, $descripcion, $imagen) {
    global $conn;
    
    try {
        $directorio_destino = $_SERVER['DOCUMENT_ROOT'] . '/ruta/a/tu/sitio/principal/uploads/img/galeria/';
        $nombre_archivo = time() . '_' . basename($imagen['name']);
        $ruta_completa = $directorio_destino . $nombre_archivo;
        $ruta_relativa = '/ruta/a/tu/sitio/principal/uploads/img/galeria/' . $nombre_archivo;

        $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($imagen['type'], $tipos_permitidos)) {
            throw new Exception('Tipo de archivo no permitido');
        }

        if ($imagen['size'] > 5000000) {
            throw new Exception('El archivo es demasiado grande');
        }

        if (!move_uploaded_file($imagen['tmp_name'], $ruta_completa)) {
            throw new Exception('Error al mover el archivo');
        }

        $categoria = isset($_POST['categoria']) && in_array($_POST['categoria'], ['educación', 'arte', 'cultura']) 
            ? $_POST['categoria'] 
            : 'educación';

        $query = "INSERT INTO galeria (titulo, descripcion, ruta_imagen, categoria, fecha_creacion) 
                  VALUES (:titulo, :descripcion, :ruta_imagen, :categoria, NOW())";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            ':titulo' => $titulo,
            ':descripcion' => $descripcion,
            ':ruta_imagen' => $ruta_relativa,
            ':categoria' => $categoria
        ]);
        return true;
    } catch (Exception $e) {
        error_log("Error al subir imagen: " . $e->getMessage());
        return false;
    }
}

function eliminarImagen($id) {
    global $conn;
    try {
        $query = "SELECT ruta_imagen FROM galeria WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $imagen = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($imagen) {
            $ruta_completa = $_SERVER['DOCUMENT_ROOT'] . $imagen['ruta_imagen'];
            if (file_exists($ruta_completa)) {
                unlink($ruta_completa);
            }
            
            $query = "DELETE FROM galeria WHERE id = :id";
            $stmt = $conn->prepare($query);
            return $stmt->execute([':id' => $id]);
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error al eliminar imagen: " . $e->getMessage());
        return false;
    }
}

?>