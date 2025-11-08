<?php
require_once dirname(__FILE__) . '/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debug: Registrar los datos recibidos
    error_log("Datos POST recibidos: " . print_r($_POST, true));
    
    $response = array();
    
    // Obtener los datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    // Debug: Registrar los valores después de la asignación
    error_log("Nombre: '$nombre'");
    error_log("Apellido: '$apellido'");
    error_log("Email: '$email'");
    error_log("Mensaje: '$mensaje'");

    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($apellido) || empty($email) || empty($mensaje)) {
        $response['status'] = 'error';
        $response['message'] = 'Por favor, complete todos los campos';
        $response['campos'] = array(
            'nombre' => empty($nombre),
            'apellido' => empty($apellido),
            'email' => empty($email),
            'mensaje' => empty($mensaje)
        );
    } else {
        try {
            // Preparar la consulta SQL
            $sql = "INSERT INTO contacto (nombre, apellido, email, mensaje) 
                    VALUES (:nombre, :apellido, :email, :mensaje)";
            
            $stmt = $conn->prepare($sql);
            
            // Vincular parámetros
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':apellido', $apellido);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':mensaje', $mensaje);
            
            // Ejecutar la consulta
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Mensaje enviado correctamente';
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Error al enviar el mensaje';
            }
        } catch(PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            $response['status'] = 'error';
            $response['message'] = 'Error en la base de datos: ' . $e->getMessage();
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>