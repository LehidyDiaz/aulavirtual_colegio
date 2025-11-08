<?php
// controllers/docentes/listar.php

require_once __DIR__ . '/../../config/db.php';

function getDocentesActivos()
{
    global $conn;

    try {
        $query = "SELECT * FROM docentes WHERE eliminado = 1";

        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
            $search = '%' . $_GET['buscar'] . '%';
            $query .= " AND (nombre LIKE :search OR apellido LIKE :search OR dni LIKE :search OR email LIKE :search)";
        }

        $query .= " ORDER BY apellido, nombre";

        $stmt = $conn->prepare($query);

        if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
            $stmt->bindParam(':search', $search, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener docentes: " . $e->getMessage());
        return [];
    }
}

$docentes = getDocentesActivos();
?>

<html>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>DNI</th>
            <th>Telefono</th>
            <th>Email</th>
            <th>Especialidad</th>
        </tr>
    </thead>
    <tbody>
        <?php $contador = 1; // Inicializa el contador 
        ?>
        <?php foreach ($docentes as $docente): ?>
            <tr>
                <td><?php echo $contador++; ?></td>
                <td><?php echo htmlspecialchars($docente['nombre']); ?></td>
                <td><?php echo htmlspecialchars($docente['apellido']); ?></td>
                <td><?php echo htmlspecialchars($docente['dni']); ?></td>
                <td><?php echo htmlspecialchars($docente['telefono']); ?></td>
                <td><?php echo htmlspecialchars($docente['email']); ?></td>
                <td><?php echo htmlspecialchars($docente['especialidad']); ?></td>


            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</html>