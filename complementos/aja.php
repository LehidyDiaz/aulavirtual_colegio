<?php
include("config/db.php");

session_start();
error_reporting(E_ALL);
$varsesion = $_SESSION["username"];
if ($varsesion == null || $varsesion === '') {
    header("location: index.php");
    die();
}

$busqueda = isset($_POST['busqueda']) ? $_POST['busqueda'] : '';
$seccion = isset($_GET['id']) ? $_GET['id'] : 'galeria';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.E. Rosa de Santa María</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
  <header>


<nav class="navbar navbar-expand-lg" style="background-color: #ea9ab2;">
    <div class="container">
        <a class="navbar-brand" href="?id=galeria" id="colegio-text">
            I.E. Rosa de Santa María
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="?id=galeria">Galería</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?id=contacto">Contacto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="?id=docente">Docentes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Cerrar Sesión</a>
                </li>
            </ul>
        </div>
    </div>
</nav>


</header>

<main>
    <?php if ($seccion === 'contacto'): ?>
        <div class="contacto">
            <section class="reservations">
                <h2 class="text-center  text-uppercase">CONTACTO</h2>
                <div class="buscar-contenedor mb-4">
                    <div class="buscar">
                        <form action="?id=contacto" method="post">
                            <input type="text" name="busqueda" placeholder="Buscar..." value="<?php echo htmlspecialchars($busqueda); ?>" class="form-control rounded-pill shadow-sm">
                            <div class="boton mt-2">
                                <input type="submit" value="Buscar" class="btn btn-pink w-100 rounded-pill">
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-container">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>NOMBRE</th>
                                <th>APELLIDO</th>
                                <th>EMAIL</th>
                                <th>MENSAJE</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $sql = "SELECT * FROM contacto WHERE mensaje LIKE :busqueda OR nombre LIKE :busqueda OR apellido LIKE :busqueda";
                                $stmt = $conn->prepare($sql);
                                $busquedaParam = "%$busqueda%";
                                $stmt->bindParam(':busqueda', $busquedaParam);
                                $stmt->execute();

                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['apellido']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['mensaje']) . "</td>";
                                    echo "</tr>";
                                }
                            } catch (PDOException $e) {
                                echo "Error: " . htmlspecialchars($e->getMessage());
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

            
            
            
            
            
        <?php elseif ($seccion === 'galeria'): ?>
            <?php
            $action = isset($_GET['action']) ? $_GET['action'] : 'listar';
            switch ($action) {
                case 'imagen':
                    include __DIR__ . '/views/galeria/galeria.php';
                    break;
                default:
                    include __DIR__ . '/views/galeria/galeria.php';
                    break;
            }
            ?>
            </div>

            </div>

        <?php elseif ($seccion === 'docente'): ?>
            <?php
            $action = isset($_GET['action']) ? $_GET['action'] : 'listar';

            switch ($action) {
                case 'crear':
                    include __DIR__ . '/views/docentes/crear.php';
                    break;
                case 'editar':
                    include __DIR__ . '/views/docentes/editar.php';
                    break;
                case 'eliminar':
                    include __DIR__ . '/controllers/docentes/eliminar.php';
                    break;
                case 'eliminados':
                    include __DIR__ . '/views/docentes/eliminados.php';
                    break;
                default:
                    include __DIR__ . '/views/docentes/index.php';
                    break;
            }
            ?>
        <?php endif; ?>
    </main>
   
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>


</html>