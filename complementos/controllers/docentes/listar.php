<?php
try {
    $busqueda = isset($_GET['buscar']) ? $_GET['buscar'] : '';

    $sql = "SELECT * FROM docentes 
            WHERE eliminado = 0 
            AND (nombre LIKE :busqueda 
            OR apellido LIKE :busqueda 
            OR dni LIKE :busqueda)
            ORDER BY apellido ASC";

    $stmt = $conn->prepare($sql);
    $busquedaParam = "%$busqueda%";
    $stmt->bindParam(':busqueda', $busquedaParam);
    $stmt->execute();
    $docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $docentes = [];
    $error = "Error: " . $e->getMessage();
}
