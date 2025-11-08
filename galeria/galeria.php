<?php
require_once __DIR__ . '/db.php';

function obtenerImagenesPorCategoria($categoria)
{
  global $conn;
  try {
    $query = "SELECT * FROM galeria WHERE categoria = :categoria ORDER BY fecha_creacion DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute([':categoria' => $categoria]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    error_log("Error al obtener imágenes: " . $e->getMessage());
    return [];
  }
}

// Obtener imágenes por categoría
$imagenesEducacion = obtenerImagenesPorCategoria('educacion');
$imagenesArte = obtenerImagenesPorCategoria('arte');
$imagenesEventos = obtenerImagenesPorCategoria('eventos');
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="keywords" content="Colegio Rosa de Santa Maria>
    <meta name=" description"
    content="Una página web de colegio centraliza información académica, comunicación y recursos para estudiantes, padres y profesores.">
  <link rel="icon" type="image/x-icon" href="/navbar1.ico">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/owl.carousel.min.css">
  <link rel="stylesheet" href="/css/owl.theme.default.min.css">
  <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/4.5.6/css/ionicons.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="css/galeria.css">
  
</head>

<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="70">
  <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
      <a class="navbar-brand d-none d-lg-block" href="/index.html" style="margin-left: -110px;">
        <!-- Para escritorio -->
        <img src="/img/navbar1.png" alt="Logo" style="height: 50px;">
        <span class="dot">.</span>
      </a>
      <a class="navbar-brand d-lg-none" href="/index.php" style="margin-left: -25px;"> <!-- Para móviles -->
        <img src="/img/navbar1.png" alt="Logo" style="height: 100px;">
        <span class="dot">.</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="/index.php#bienvenidos">BIENVENIDOS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/index.php#team">PERSONAL</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/index.php#about">NUESTRO COLEGIO</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/index.php#services">NUESTROS NIVELES</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#portfolio">GALERIA</a> <!-- Este queda igual -->
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/index.php#blog">REQUISITOS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/index.php" data-bs-toggle="modal" data-bs-target="#exampleModal">CONTACTOS</a>
          </li>
        </ul>
        <a href="https://aulavirtual.colegiorosadesantamaria.com/login/index.php" class="btn btn-brand ms-lg-3">AULA VIRTUAL</a>
      </div>
    </div>
  </nav>
  <div class="home-slider owl-carousel js-fullheight">
    <div class="slider-item js-fullheight" style="background-image:url(images/slider-1.jpg);">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center">
          <div class="col-md-12 ftco-animate">
            <div class="text w-100 text-center">
              <h2>Inspirando Mentes Jóvenes</h2>
              <h1 class="mb-3">EDUCACIÓN</h1>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="slider-item js-fullheight" style="background-image:url(images/slider-2.jpg);">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center">
          <div class="col-md-12 ftco-animate">
            <div class="text w-100 text-center">
              <h2>Expresión a través del Movimiento</h2>
              <h1 class="mb-3">DANZA</h1>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="slider-item js-fullheight" style="background-image:url(images/slider-3.jpg);">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center">
          <div class="col-md-12 ftco-animate">
            <div class="text w-100 text-center">
              <h2>Vive la Experiencia Escolar</h2>
              <h1 class="mb-3">CELEBRACIÓN</h1>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Galería -->
  <div class="container mt-5">

    <!-- Sección: Educación -->
    <h2 class="text-center mb-4 position-relative">
      EDUCACIÓN
      <div class="separator"></div>
    </h2>
    <div class="row section-frame p-3">
      <?php foreach ($imagenesEducacion as $imagen): ?>
        <div class="col-lg-4 col-md-12 mb-4">
          <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
            alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" data-bs-toggle="modal"
            data-bs-target="#modal-<?php echo $imagen['id']; ?>" />
        </div>

        <!-- Modal para cada imagen -->
        <div class="modal fade" id="modal-<?php echo $imagen['id']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">
                  <?php echo htmlspecialchars($imagen['titulo']); ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
                alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" />
                <p class="mt-3">
                  <?php echo htmlspecialchars($imagen['descripcion']); ?>
                </p>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Repite el mismo patrón para Arte y Eventos -->
    <!-- Sección: Arte -->
    <div class="container mt-5">
    <h2 class="text-center mt-5 mb-4 position-relative">
      ARTE
      <div class="separator"></div>
    </h2>
    <div class="row section-frame p-3">
      <?php foreach ($imagenesArte as $imagen): ?>
        <div class="col-lg-4 col-md-12 mb-4">
          <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
            alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" data-bs-toggle="modal"
            data-bs-target="#modal-<?php echo $imagen['id']; ?>" />
        </div>

        <!-- Modal para cada imagen -->
        <div class="modal fade" id="modal-<?php echo $imagen['id']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">
                  <?php echo htmlspecialchars($imagen['titulo']); ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
                alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" />
                <p class="mt-3">
                  <?php echo htmlspecialchars($imagen['descripcion']); ?>
                </p>
              </div>
            </div>
          </div>
      <?php endforeach; ?>
    </div>

    </div>

    <!-- Sección: Eventos -->
    <h2 class="text-center mt-5 mb-4 position-relative">
      EVENTOS
      <div class="separator"></div>
    </h2>
    <div class="row section-frame p-3">
      <?php foreach ($imagenesEventos as $imagen): ?>
        <div class="col-lg-4 col-md-12 mb-4">
          <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
            alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" data-bs-toggle="modal"
            data-bs-target="#modal-<?php echo $imagen['id']; ?>" />
        </div>
      </div>
        <!-- Modal para cada imagen -->
        <div class="modal fade" id="modal-<?php echo $imagen['id']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">
                  <?php echo htmlspecialchars($imagen['titulo']); ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <img src="https://admin.colegiorosadesantamaria.com/<?php echo htmlspecialchars($imagen['ruta_imagen']); ?>"
                  class="w-100 shadow-1-strong rounded mb-4"
                alt="<?php echo htmlspecialchars($imagen['titulo']); ?>" />
                <p class="mt-3">
                  <?php echo htmlspecialchars($imagen['descripcion']); ?>
                </p>
              </div>
            </div>
          </div>
      <?php endforeach; ?>
    </div>
    <!-- Fin de la Galería -->


    <!-- Modal for first image -->
    <div class="modal fade" id="imageModal1" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for second image -->
    <div class="modal fade" id="imageModal2" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain1.webp" class="w-100"
              alt="Wintry Mountain Landscape" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for third image -->
    <div class="modal fade" id="imageModal3" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain2.webp" class="w-100"
              alt="Mountains in the Clouds" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for fourth image -->
    <div class="modal fade" id="imageModal4" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for fifth image -->
    <div class="modal fade" id="imageModal5" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(18).webp" class="w-100"
              alt="Waves at Sea" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for sixth image -->
    <div class="modal fade" id="imageModal6" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain3.webp" class="w-100"
              alt="Yosemite National Park" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for seventh image -->
    <div class="modal fade" id="imageModal7" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for eighth image -->
    <div class="modal fade" id="imageModal8" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain1.webp" class="w-100"
              alt="Wintry Mountain Landscape" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for ninth image -->
    <div class="modal fade" id="imageModal9" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain2.webp" class="w-100"
              alt="Mountains in the Clouds" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for tenth image -->
    <div class="modal fade" id="imageModal10" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for eleventh image -->
    <div class="modal fade" id="imageModal11" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(18).webp" class="w-100"
              alt="Waves at Sea" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for twelfth image -->
    <div class="modal fade" id="imageModal12" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain3.webp" class="w-100"
              alt="Yosemite National Park" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for thirteenth image -->
    <div class="modal fade" id="imageModal13" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for fourteenth image -->
    <div class="modal fade" id="imageModal14" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain1.webp" class="w-100"
              alt="Wintry Mountain Landscape" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for fifteenth image -->
    <div class="modal fade" id="imageModal15" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain2.webp" class="w-100"
              alt="Mountains in the Clouds" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for sixteenth image -->
    <div class="modal fade" id="imageModal16" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(73).webp" class="w-100"
              alt="Boat on Calm Water" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for seventeenth image -->
    <div class="modal fade" id="imageModal17" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Horizontal/Nature/4-col/img%20(18).webp" class="w-100"
              alt="Waves at Sea" />
          </div>
        </div>
      </div>
    </div>

    <!-- Modal for eighteenth image -->
    <div class="modal fade" id="imageModal18" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-body">
            <img src="https://mdbcdn.b-cdn.net/img/Photos/Vertical/mountain3.webp" class="w-100"
              alt="Yosemite National Park" />
          </div>
        </div>
      </div>
    </div>






    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
          <div class="modal-body p-0">
            <div class="container-fluid">
              <div class="row gy-4">
                <div class="col-lg-4 col-sm-12 bg-cover" style="background-image: url(/img/c2.jpg); min-height:300px;">
                  <div>

                  </div>
                </div>
                <div class="col-lg-8">
                  <form class="p-lg-5 col-12 row g-3">
                    <div>
                      <h1>SI TIENES ALGUNA DUDAS DEJANOS AQUI</h1>
                      <p>No dude en contactarnos y nos comunicaremos con usted lo antes posible.</p>
                    </div>
                    <div class="col-lg-6">
                      <label for="userName" class="form-label">Nombres Completos</label>
                      <input type="text" class="form-control" placeholder="Jon" id="userName"
                        aria-describedby="emailHelp">
                    </div>
                    <div class="col-lg-6">
                      <label for="userName" class="form-label">Apellidos Completos</label>
                      <input type="text" class="form-control" placeholder="Doe" id="userName"
                        aria-describedby="emailHelp">
                    </div>
                    <div class="col-12">
                      <label for="userName" class="form-label">Correo Electronico</label>
                      <input type="email" class="form-control" placeholder="Johndoe@example.com" id="userName"
                        aria-describedby="emailHelp">
                    </div>
                    <div class="col-12">
                      <label for="exampleInputEmail1" class="form-label">Introducir mensaje</label>
                      <textarea name="" placeholder="Esto se ve genial y bonito" class="form-control" id=""
                        rows="4"></textarea>
                    </div>

                    <div class="col-12">
                      <button type="submit" class="btn btn-brand">Enviar mensaje</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <script src="/js/jquery.min.js"></script>
    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/owl.carousel.min.js"></script>
    <script src="/js/app.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>


</html>