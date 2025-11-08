<?php
require_once dirname(__FILE__) . '/../../config/db.php';

if (isset($_GET['docente_id'])) {
    try {
        $stmt = $conn->prepare("UPDATE docentes SET eliminado = 1 WHERE id = :id");
        $stmt->execute(['id' => $_GET['docente_id']]);
        
        header('Location: ../../aja.php?id=docente&message=deleted');
        exit;
        
    } catch(PDOException $e) {
        header('Location: ../../aja.php?id=docente&error=' . urlencode($e->getMessage()));
        exit;
    }
}