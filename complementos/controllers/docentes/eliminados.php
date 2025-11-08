<?php

require_once dirname(__FILE__) . '/../../config/db.php';

// Obtener docentes eliminados
function getDocentesEliminados() {
    global $conn;
    try {
        $query = "SELECT * FROM docentes WHERE eliminado = 1 ORDER BY apellido, nombre";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener docentes eliminados: " . $e->getMessage());
        return [];
    }
}

// Restaurar docente
function restaurarDocente($docente_id) {
    global $conn;
    try {
        $query = "UPDATE docentes SET eliminado = 0 WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id', $docente_id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error al restaurar docente: " . $e->getMessage());
        return false;
    }
}

// Manejar la acción de restaurar
if (isset($_GET['action']) && $_GET['action'] === 'restaurar' && isset($_GET['docente_id'])) {
    $docente_id = $_GET['docente_id'];
    
    if (restaurarDocente($docente_id)) {
        header("Location: ?id=docente&action=eliminados&message=restored");
        exit();
    } else {
        header("Location: ?id=docente&action=eliminados&message=error&error=No se pudo restaurar el docente");
        exit();
    }
}

// Obtener la lista de docentes eliminados
$docentes = getDocentesEliminados();