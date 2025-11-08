<?php
// Al inicio del archivo, antes de cualquier otra cosa
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Intenta la conexión e imprime cualquier error
try {
    include("config/db.php");
} catch (Exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['btningresar'])) {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $error_message = 'LOS CAMPOS ESTÁN VACÍOS';
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];

        try {
            $stmt = $conn->prepare("SELECT * FROM usuario WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user) {
                if (password_verify($password, $user->password)) {
                    $_SESSION['username'] = $username;
                    $_SESSION['username_id'] = $user->id;
                    header('Location: aja.php');
                    exit();
                } else {
                    $error_message = 'ACCESO DENEGADO';
                }
            } else {
                $error_message = 'USUARIO NO ENCONTRADO';
            }
        } catch (PDOException $e) {
            $error_message = 'Error en la base de datos';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.E. Rosa de Santa María</title>
    <!-- Agregar enlace a Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">

</head>
<body>
    <div id="main-wrapper" class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0">
                    <div class="card-body p-0">
                        <div class="row no-gutters">
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="mb-5">
                                        <h3 class="h4 font-weight-bold text-theme">Inicio de sesión</h3>
                                    </div>
                                    <h6 class="h5 mb-0">¡Bienvenido de nuevo!</h6>
                                    <p class="text-muted mt-2 mb-5">Introduce tu nombre de usuario y contraseña para acceder.</p>

                                    <!-- Formulario -->
                                    <form method="post">
                                        <div class="form-group">
                                            <input class="form-control bg-light" type="text" placeholder="Username" name="username">
                                        </div>
                                        <div class="form-group mt-1">
                                            <input class="form-control bg-light" type="password" placeholder="Contraseña" name="password">
                                        </div>
                                        <!-- Mensaje de error si existe -->
                                        <div class="acceso">
                                            <?php if (isset($error_message)): ?>
                                                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <input name="btningresar" class="btn btn-secondary text-white w-100 mt-4 fw-semibold shadow-sm" 
                                                type="submit" value="INGRESAR">
                                        </div>
                                    </form>
                                    <!-- Fin formulario -->
                                </div>
                            </div>

                            <!-- Columna secundaria (puedes personalizarla si deseas) -->
                            <div class="col-lg-6 d-none d-lg-inline-block">
                                <div class="account-block rounded-right">
                                    <div class="overlay rounded-right"></div>
                                    <div class="account-testimonial">
                                        <h4 class="text-white mb-4">¡Bienvenido al Panel de Administración!</h4>
                                        <p class="lead text-white">"Una herramienta esencial para gestionar eficientemente todas las actividades escolares. ¡Optimiza la experiencia educativa!</p>
                                        <p>- Usuario Admin</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end card-body -->
                </div>
                <!-- end card -->
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->

    <!-- Agregar script de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

