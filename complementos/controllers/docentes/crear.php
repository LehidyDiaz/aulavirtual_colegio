<?php
require_once dirname(__FILE__) . '/../../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "INSERT INTO docentes (nombre, apellido, dni, telefono, email, especialidad) 
                VALUES (:nombre, :apellido, :dni, :telefono, :email, :especialidad)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'dni' => $_POST['dni'],
            'telefono' => $_POST['telefono'],
            'email' => $_POST['email'],
            'especialidad' => $_POST['especialidad']
        ]);
        
        echo json_encode(['success' => true, 'message' => 'Profesor agregado correctamente']);
        
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}