<?php
include 'bd_pdo.php'; 

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['id_usuario'];
$recetas = $pdo->prepare("SELECT * FROM public.fn_recetas_por_usuario(:id_user);");
$recetas->execute(['id_user' => $id_user]);
$lista2 = $recetas->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Recetas</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
    <link rel="stylesheet" href="styles/buttons.css">
    <link rel="stylesheet" href="styles/body.css">
    <link rel="stylesheet" href="styles/footer.css">

    <style>
      .card-receta:hover {
        transform: scale(1.02);
        box-shadow: 0 0 15px rgba(0,0,0,0.15);
      }
    </style>
</head>
    
<body class="bg-glass d-flex flex-column min-vh-100">

<?php include 'header_user.php'; ?>

<main class="flex-grow-1 container py-5">
  <div class="overflow-y-auto" style="max-height: 75vh;">
    <h1 class="text-center mb-4">Mis Recetas</h1>
    <div class="row justify-content-center g-4">
      <?php foreach ($lista2 as $receta): ?>
        <div class="col-md-4">
          <div class="card card-receta shadow-sm h-100">
            <div class="card-body d-flex flex-column justify-content-between">
              <h5 class="card-title text-primary"><?php echo htmlspecialchars($receta['nombre_receta']); ?></h5>
              <button 
                class="btn btn-outline-primary mt-3" 
                data-bs-toggle="modal" 
                data-bs-target="#modalReceta" 
                data-nombre="<?php echo htmlspecialchars($receta['nombre_receta']); ?>" 
                data-descripcion="<?php echo htmlspecialchars($receta['descripcion']); ?>">
                Ver más
              </button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>



<?php include 'footer_user.php'; ?>

<!-- Modal -->
<div class="modal fade" id="modalReceta" tabindex="-1" aria-labelledby="modalRecetaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalRecetaLabel">Detalles de la receta</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <h4 id="modalNombre" class="text-primary"></h4>
        <p id="modalDescripcion" class="mt-3 fs-5"></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
  const modal = document.getElementById('modalReceta');
  modal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    const nombre = button.getAttribute('data-nombre');
    const descripcion = button.getAttribute('data-descripcion');

    modal.querySelector('#modalNombre').textContent = nombre;
    modal.querySelector('#modalDescripcion').textContent = descripcion;
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  $(document).ready(function () {
    $("h1.text-center").css({ opacity: 0, marginTop: "20px" })
                       .animate({ opacity: 1, marginTop: "0px" }, 700);

    $(".card-receta").each(function (index) {
      $(this).css({ opacity: 0, transform: "translateY(30px)" })
             .delay(index * 150)
             .animate({ opacity: 1, transform: "translateY(0px)" }, 600);
    });

    $(".btn-outline-primary").hover(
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

    $('#modalReceta').on('shown.bs.modal', function () {
      $('#modalNombre').css({ opacity: 0, marginTop: "10px" })
                       .animate({ opacity: 1, marginTop: "0px" }, 400);
      $('#modalDescripcion').css({ opacity: 0 })
                            .delay(200)
                            .animate({ opacity: 1 }, 400);
    });
  });
</script>
</body>
</html>
