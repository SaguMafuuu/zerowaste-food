<!DOCTYPE html>
<html lang="es" ng-app="miApp">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="styles/index.css">
  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/body.css">
  <link rel="stylesheet" href="styles/footer.css">
</head>
<body class="bg-glass d-flex flex-column min-vh-100" ng-controller="MainController">

  <?php include 'header.php'; ?>

  <main class="flex-grow-1 mt-5" style="background-color: transparent;">
    <section class="hero-section container">
      <div class="text-center">
        
        <div class="hero-text text-center text-md-start mb-4 mb-md-0">
          <h5 class="text-uppercase text-secondary">ZeroWaste</h5>
          <h1 class="mb-3">Empieza a hacer un<br>Zeroway</h1>
          <p class="mb-4">Transforma tus sobras en recetas maravillosas.</p>

          <div class="alert alert-info mt-3">
            Fecha y hora actual: <strong>{{ fechaActual | date:'dd/MM/yyyy HH:mm:ss' }}</strong>
          </div>

          <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
            <a href="login.php" class="btn btn-dark px-4 py-2">Ingresar</a>
            <a href="signup.php" class="btn btn-light px-4 py-2">Registrarse</a>
          </div>
        </div>

      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>


  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
  <script>
    angular.module('miApp', [])
      .controller('MainController', function($scope, $interval) {
        $scope.fechaActual = new Date();
        $interval(function() {
          $scope.fechaActual = new Date();
        }, 1000);
      });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(document).ready(function() {
  
      $(".hero-section .hero-text").hide().fadeIn(1000);

      $(".btn").hover(
        function() {
          $(this).css({
            "transform": "scale(1.05)",
            "box-shadow": "0 4px 12px rgba(0,0,0,0.2)"
          });
        },
        function() {
          $(this).css({
            "transform": "scale(1)",
            "box-shadow": "none"
          });
        }
      );

      
      $("h1").hover(
        function() {
          $(this).css({
            "color": "#198754", 
            "transform": "scale(1.03)"
          });
        },
        function() {
          $(this).css({
            "color": "",
            "transform": "scale(1)"
          });
        }
      );
    });
  </script>
</body>
</html>
