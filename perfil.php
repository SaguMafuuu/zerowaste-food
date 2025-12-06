<?php
include 'bd_pdo.php'; 
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$usuario_actual = $_SESSION['usuario'];
$usuario_id = $_SESSION["id_usuario"];

$stmt = $pdo->prepare("
    SELECT r.id_refri, r.nombre
    FROM public.refrigerador r
    INNER JOIN public.usuario_refrigerador ur ON r.id_refri = ur.id_refri
    WHERE ur.id_user = :id 
  ");
  $stmt->execute(['id' => $usuario_id]);
  $refris = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="styles/body.css">
  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/home.css">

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
      height: 30s0px; 
      width: 100%;
    }

    .card-body a {
      border-radius: 0.5rem;
    }
  </style>
</head>

<body class="bg-glass d-flex flex-column min-vh-100">

  
  <?php include 'header_user.php'; ?>

  <div class="container text-center mt-5">
    <h1 class="welcome-title mb-5">Perfil de: <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>

    <div class="row justify-content-center g-4">
      
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Agregar_Refri.png" alt="Registrar Super" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Agregar Refrigerador</h5>
            <a class="btn btn-light w-100" data-bs-toggle="modal" data-bs-target="#modalAgregarRefri">Ir</a>

          </div>
        </div>
      </div>

      
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refri_ImpInv.png" alt="Inventario en Refri" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Imprimir Inventario</h5>
            <a href="exportar_inventario.php" class="btn btn-light w-100">Ir</a>
          </div>
        </div>
      </div>

       <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/adios.png" alt="Registrar Super" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Eliminar Refri</h5>
            <a class="btn btn-light w-100" data-bs-toggle="modal" data-bs-target="#modalEliminarRefri">Ir</a>

          </div>
        </div>
      </div>

   
      <div class="col-10 col-sm-6 col-md-4 col-lg-3">
        <div class="card card-option shadow-sm h-100">
          <img src="assets/images/Refri_Editando.png" alt="Recomendaciones" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Editar Usuario</h5>
            <a class="btn btn-light w-100" data-bs-toggle="modal" data-bs-target="#modalAgregarUsuario">Ir</a>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal Agregar Usuario -->
<div class="modal fade" id="modalAgregarUsuario" tabindex="-1" aria-labelledby="modalUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditarUsuario" action="editar_usuario.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalUsuarioLabel">Editar Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-text text-muted">Te llamabas: <strong><?= htmlspecialchars($usuario_actual) ?></strong></label>
        <input type="text" name="usuario_editado" class="form-control mt-2" placeholder="Nuevo nombre de usuario" required>
        
        <input type="password" name="nueva_password" id="nueva_password" class="form-control mt-3" placeholder="Nueva contraseña" required>
        <input type="password" name="confirmar_password" id="confirmar_password" class="form-control mt-2" placeholder="Confirmar contraseña" required>
        
        <div id="errorMensaje" class="text-danger mt-2" style="display: none;"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Agregar Refri -->
<div class="modal fade" id="modalAgregarRefri" tabindex="-1" aria-labelledby="modalRefriLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="agregar_refri.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalRefriLabel">Agregar Refrigerador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" name="nombre_refri" class="form-control" placeholder="Nombre del nuevo refri" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Agregar</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalEliminarRefri" tabindex="-1" aria-labelledby="modalEliminarRefriLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="eliminar_refri.php" method="POST">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="modalEliminarRefriLabel">Eliminar Refrigerador</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="id_refri" class="form-label">Selecciona el refrigerador:</label>
            <select name="id_refri" id="id_refri" class="form-select" required>
              <?php foreach ($refris as $refri): ?>
                <option value="<?= $refri['id_refri'] ?>"><?= htmlspecialchars($refri['nombre']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </div>
      </form>
    </div>
  </div>
</div>




  <?php include 'footer_user.php'; ?>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('formEditarUsuario').addEventListener('submit', function(event) {
      const usuario = document.querySelector('[name="usuario_editado"]').value.trim();
      const pass = document.getElementById('nueva_password').value.trim();
      const confirmPass = document.getElementById('confirmar_password').value.trim();
      const errorDiv = document.getElementById('errorMensaje');

      errorDiv.style.display = 'none';
      errorDiv.textContent = '';

      if (!usuario || !pass || !confirmPass) {
        errorDiv.textContent = 'Por favor, completa todos los campos.';
        errorDiv.style.display = 'block';
        event.preventDefault();
        return;
      }

      if (pass !== confirmPass) {
        errorDiv.textContent = 'Las contraseñas no coinciden.';
        errorDiv.style.display = 'block';
        event.preventDefault();
      }
    });
</script>
<script>
  $(document).ready(function () {
    
    $(".container").hide().fadeIn(700);

 
    $(".welcome-title").css({ opacity: 0, marginTop: "20px" })
                       .animate({ opacity: 1, marginTop: "0px" }, 800);

   
    $(".card-option").each(function (index) {
      $(this).css({ opacity: 0, transform: "scale(0.95)" })
             .delay(index * 150)
             .animate({ opacity: 1, transform: "scale(1)" }, 600);
    });

    
    $(".card-body .btn").hover(
      function () {
        $(this).css({
          transform: "scale(1.05)",
          boxShadow: "0 4px 12px rgba(0,0,0,0.2)"
        });
      },
      function () {
        $(this).css({
          transform: "scale(1)",
          boxShadow: "none"
        });
      }
    );

    
    $('#modalAgregarUsuario, #modalAgregarRefri').on('shown.bs.modal', function () {
      $(this).find('.modal-body, .modal-footer').css({ opacity: 0, marginTop: "20px" })
                                                .animate({ opacity: 1, marginTop: "0px" }, 500);
    });
  });
</script>
</body>
</html>
