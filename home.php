<?php 
include 'bd_pdo.php'; 
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include 'actualizar_estado_alimentos.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles/body.css">
  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/home.css">

  
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <style>
    .card-option {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 1rem;
    }

    .card-option:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .card-option img {
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
      object-fit: cover;
      height: 300px;
      width: 100%;
    }

    .card-body a {
      border-radius: 0.5rem;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
  </style>
</head>

<body class="bg-glass d-flex flex-column min-vh-100">

  <?php include 'header_user.php'; ?>

  <main class="container text-center mt-5 flex-grow-1 mb-5">
    <h1 class="welcome-title mb-5">¡Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>

    <div class="row justify-content-center g-4">
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refri_Registrando.png" alt="Registrar Super" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Registrar Super</h5>
            <a href="registrar_super.php" class="btn btn-light w-100">Ir</a>
          </div>
        </div>
      </div>

      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refri_Abriendose.png" alt="Inventario en Refri" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Inventario en Refri</h5>
            <a href="inventario_refri.php" class="btn btn-light w-100">Ir</a>
          </div>
        </div>
      </div>

      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refrigeradoreceta.png" alt="Revisar Recetas" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Revisar Recetas</h5>
            <a href="revision_receta.php" class="btn btn-light w-100">Ir</a>
          </div>
        </div>
      </div>

      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refri_Chef.png" alt="Recomendaciones" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Recomendaciones</h5>
            <a href="recetas.php" class="btn btn-light w-100">Ir</a>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include 'footer_user.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  
  <script>
    $(document).ready(function () {
      
      $(".welcome-title")
        .css({ opacity: 0, marginTop: "30px" })
        .animate({ opacity: 1, marginTop: "0px" }, 800);

      
      $(".card-option").each(function (index) {
        $(this)
          .delay(index * 200)
          .css({ opacity: 0, transform: "translateY(30px)" })
          .animate({ opacity: 1, transform: "translateY(0)" }, 600);
      });

      
      $(".btn").hover(
        function () {
          $(this).css({
            transform: "scale(1.05)",
            boxShadow: "0 4px 12px rgba(0, 0, 0, 0.15)"
          });
        },
        function () {
          $(this).css({
            transform: "scale(1)",
            boxShadow: "none"
          });
        }
      );
    });
  </script>

</body>
</html>
