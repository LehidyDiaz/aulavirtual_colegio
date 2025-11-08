<?php
require_once dirname(__FILE__) . '/../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    try {
        $sql = "UPDATE docentes 
                SET nombre = :nombre, 
                    apellido = :apellido, 
                    dni = :dni, 
                    telefono = :telefono, 
                    email = :email, 
                    especialidad = :especialidad 
                WHERE id = :id";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'id' => $_POST['id'],
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'dni' => $_POST['dni'],
            'telefono' => $_POST['telefono'],
            'email' => $_POST['email'],
            'especialidad' => $_POST['especialidad']
        ]);
        
        header('Location: ../../aja.php?id=docente&message=updated');
        exit;
        
    } catch(PDOException $e) {
        header('Location: ../../aja.php?id=docente&error=' . urlencode($e->getMessage()));
        exit;
    }
}