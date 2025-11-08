<?php
require_once __DIR__ . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['imagen_id'])) {
    $imagen_id = filter_var($_GET['imagen_id'], FILTER_VALIDATE_INT);
    
    if ($imagen_id === false) {
        header("Location: ?id=galeria&error=invalid_id");
        exit;
    }
    
    try {
        $query = "SELECT ruta_imagen FROM galeria WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->execute([':id' => $imagen_id]);
        $imagen = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($imagen) {
            $ruta_completa = $_SERVER['DOCUMENT_ROOT'] . $imagen['ruta_imagen'];
            
            if (file_exists($ruta_completa)) {
                unlink($ruta_completa);
            }
            
            $query = "DELETE FROM galeria WHERE id = :id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':id' => $imagen_id]);
            
            header("Location: ?id=galeria&message=deleted");
            exit;
        } else {
            header("Location: ?id=galeria&error=not_found");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Error al eliminar imagen: " . $e->getMessage());
        header("Location: ?id=galeria&error=delete_failed");
        exit;
    }
} else {
    header("Location: ?id=galeria");
    exit;
}
?>