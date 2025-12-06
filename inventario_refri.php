<?php
include 'bd_pdo.php'; 

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}



$tipo_alimento = ($_POST['tipo_alimento'] ?? '') !== '' ? $_POST['tipo_alimento'] : null;
$refrigerador  = ($_POST['refrigerador'] ?? '') !== '' ? $_POST['refrigerador'] : null;
$fecha         = ($_POST['fecha'] ?? '') !== '' ? $_POST['fecha'] : date('Y-m-d');
$usuario_id    = $_SESSION["id_usuario"];

try {
    $stmt = $pdo->prepare('
        SELECT * 
        FROM imprimir_inventario(
            :usuario,               
            :refri,                
            :fecha,     
            :tipo        
        );
    ');

    $stmt->bindParam(':usuario', $usuario_id);
    $stmt->bindParam(':refri', $refrigerador);
    $stmt->bindParam(':fecha', $fecha);
    $stmt->bindParam(':tipo', $tipo_alimento);

    //echo "Parámetros:\n";
    /*
    var_dump([
        'usuario' => $usuario_id,
        'refri' => $refrigerador,
        'fecha' => $fecha,
        'tipo' => $tipo_alimento
    ]);*/

    
    $stmt->execute();

    $filas = $stmt->fetchAll();
} catch (PDOException $e) {
   
}

$stmt = $pdo->prepare('
SELECT id_tipo, nombre_tipo
	FROM public.tipos_alimento;
');
$stmt->execute();
$tipo_alimnetos = $stmt->fetchAll();

$stmt = $pdo->prepare('
SELECT 
    u.id_user,
    u.username,
    r.id_refri,
    r.nombre AS nombre_refri
FROM 
    usuarios u
JOIN 
    usuario_refrigerador ur ON u.id_user = ur.id_user
JOIN 
    refrigerador r ON ur.id_refri = r.id_refri
WHERE u.id_user = :id_user

');
$stmt->bindParam(':id_user', $_SESSION['id_usuario']);
$stmt->execute();
$refrigeradores_usu = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="styles/body.css"> 
    <link rel="stylesheet" href="styles/buttons.css">
    <link rel="stylesheet" href="styles/inventario.css">
</head>
<body class="bg-glass d-flex flex-column min-vh-100">

<?php include 'header_user.php'; ?>

<div class="container mt-5">
  <div class="card shadow-lg border-0">
    <div class="card-header d-flex justify-content-between align-items-center card-header-custom">
      <h4 class="mb-0">Inventario</h4>
    </div>
    <div class="card-body bg-light">
      <form action="inventario_refri.php" method="post">
        <div class="mb-3 row align-items-center">
          <label for="tipo_alimento" class="col-sm-4 col-form-label fw-semibold">Tipo de Alimento</label>
          <div class="col-sm-8">
            <select id="tipo_alimento" name="tipo_alimento" class="form-select">
              <option value="">Todos</option>
              <?php foreach ($tipo_alimnetos as $tipo) { ?>
                <option value="<?php echo $tipo["nombre_tipo"]; ?>">
                  <?php echo $tipo["nombre_tipo"]; ?>
                </option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="mb-3 row align-items-center">
          <label for="refrigerador" class="col-sm-4 col-form-label fw-semibold">Refrigeradores</label>
          <div class="col-sm-8">
            <select id="refrigerador" name="refrigerador" class="form-select">
              <option value="">Todos</option>
              <?php foreach ($refrigeradores_usu as $tipo) { ?>
                <option value="<?php echo $tipo["id_refri"]; ?>">
                  <?php echo $tipo["nombre_refri"]; ?>
                </option>
              <?php } ?>
            </select>
          </div>
        </div>

        <div class="mb-4 row align-items-center">
          <label for="fecha" class="col-sm-4 col-form-label fw-semibold">Fecha</label>
          <div class="col-sm-8">
            <input type="date" id="fecha" name="fecha" class="form-control">
          </div>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-dark me-2">
            <i class="bi bi-filter-circle"></i> Filtrar
          </button>
          <button type="reset" class="btn btn-light">
            <i class="bi bi-x-circle"></i> Limpiar
          </button>
        </div>
      </form>
    </div>
  </div>


<div class="container mt-5 mb-5">
  <div class="row justify-content-center text-center">
    
    <div class="col-6 col-md-4 mb-3">
      <img src="assets/images/RefriFeliz_Verde.png" alt="Alimento no caduco" class="img-fluid mb-1" style="max-height: 100px;">
      <div class="text-muted small">Alimento no caduco</div>
    </div>
    
    <div class="col-6 col-md-4 mb-3">
      <img src="assets/images/RefriAmarillo.png" alt="Alimento apunto de caducar" class="img-fluid mb-1" style="max-height: 100px;">
      <div class="text-muted small">Alimento a punto de caducar</div>
    </div>
    
    <div class="col-6 col-md-4 mb-3">
      <img src="assets/images/RefriEnojado_Rojo.png" alt="Alimento caduco" class="img-fluid mb-1" style="max-height: 100px;">
      <div class="text-muted small">Alimento caduco</div>
    </div>
  </div>
</div>



  <?php if (!empty($filas)) { ?>
    <div class="card shadow-lg border-0 mt-4 mb-5 ">
     <div class="card-header card-header-success-custom">
        <h5 class="mb-0">Resultados del Inventario</h5>
      </div>
      <div class="card-body table-responsive">
        <table class="table table-striped table-hover text-center align-middle">
         <thead class="table-light">
  <tr>
    <th>Nombre</th>
    <th>Cantidad</th>
    <th>Tipo</th>
    <th>Caducidad</th>
     <th>Eliminar</th>
     <th>Editar Caducidad</th>

  </tr>
</thead>
<tbody>
  <?php foreach ($filas as $fila) { ?>
    <tr>
      <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
      <td>
        <button class="btn btn-outline-danger btn-sm btn-menos" data-id="<?php echo $fila['id_alimento']; ?>">-</button>
        <span id="cantidad-<?php echo $fila['id_alimento']; ?>" class="mx-2">
          <?php echo htmlspecialchars($fila['cantidad']); ?>
        </span>
        <button class="btn btn-outline-success btn-sm btn-mas" data-id="<?php echo $fila['id_alimento']; ?>">+</button>
      </td>
      <td><?php echo htmlspecialchars($fila['tipo']); ?></td>
      <td>
        <?php
            $fecha_caducidad = new DateTime($fila["fecha_caducidad"]);
            $fecha_actual = new DateTime();
            $dias_diferencia = (int)$fecha_actual->diff($fecha_caducidad)->format('%r%a');

            if ($dias_diferencia >= 5) {
              $imagen = 'assets/images/RefriFeliz_Verde.png';
            } elseif ($dias_diferencia >= 1) {
              $imagen = 'assets/images/RefriAmarillo.png';
            } else {
              $imagen = 'assets/images/RefriEnojado_Rojo.png';
            }
        ?>
        <img src="<?php echo $imagen; ?>" alt="Estado" height="64">
      </td>

      <td>
        <button 
        class="btn btn-danger btn-sm" 
        data-bs-toggle="modal" 
        data-bs-target="#modalEliminar" 
        data-id="<?php echo $fila['id_alimento']; ?>">
        <i class="bi bi-trash"></i>
        </button>
      </td>
      <td>
  <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditarFecha"
          data-id="<?php echo $fila['id_alimento']; ?>"
          data-fecha="<?php echo $fila['fecha_caducidad']; ?>">
    <i class="bi bi-calendar-date"></i>
  </button>
</td>

    </tr>
  <?php } ?>
</tbody>
        </table>
      </div>
    </div>
  <?php } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') { ?>
    <div class="alert alert-warning mt-4 text-center" role="alert">
      <i class="bi bi-exclamation-triangle-fill"></i> No se encontraron resultados con los filtros seleccionados.
    </div>
  <?php } ?>
</div>

<?php include 'footer_user.php'; ?>



<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalEliminarLabel">Confirmar Eliminación</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        ¿Estás seguro de que deseas eliminar este alimento?
      </div>
      <div class="modal-footer">
        <form action="eliminar_alimento.php" method="POST">
          <input type="hidden" name="id_alimento" id="idAlimentoEliminar">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
      </div>
    </div>
  </div>
</div>

  <!-- -->

<div class="modal fade" id="modalEditarFecha" tabindex="-1" aria-labelledby="modalEditarFechaLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="actualizar_fechaa.php" method="POST">
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title" id="modalEditarFechaLabel">Editar Fecha de Caducidad</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_alimento" id="editarIdAlimento">
          <div class="mb-3">
            <label for="editarNuevaFecha" class="form-label">Nueva Fecha:</label>
            <input type="date" class="form-control" name="nueva_fecha" id="editarNuevaFecha" required>
            <div id="errorFecha" class="form-text text-danger d-none">La fecha no puede ser menor a hoy.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-warning">Actualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.btn-mas, .btn-menos').forEach(button => {
    button.addEventListener('click', async () => {
        const id = button.dataset.id;
        const span = document.getElementById('cantidad-' + id);
        const actual = parseInt(span.textContent);
        const cambio = button.classList.contains('btn-mas') ? 1 : -1;
        const nuevaCantidad = actual + cambio;

        
        if (nuevaCantidad < 0) return;

        try {
            const response = await fetch('actualizar_cantidad.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_alimento=${id}&cantidad=${nuevaCantidad}`
            });

            if (response.ok) {
                span.textContent = nuevaCantidad;

                const btnMas = document.querySelector(`.btn-mas[data-id="${id}"]`);
                const btnMenos = document.querySelector(`.btn-menos[data-id="${id}"]`);

                if (nuevaCantidad === 0) {
                    
                    btnMas.disabled = true;
                    btnMenos.disabled = true;

                    
                    const contenedor = document.getElementById('alimento-' + id);
                    if (contenedor) contenedor.classList.add('agotado');

                  
                    span.textContent = 'Agotado';
                } else {
                    
                    btnMas.disabled = false;
                    btnMenos.disabled = false;
                }
            } else {
                alert("Error al actualizar la cantidad");
            }
        } catch (error) {
            console.error("Error en la petición:", error);
            alert("Error de red al actualizar");
        }
    });
});
</script>

<script>
  const modalEliminar = document.getElementById('modalEliminar');
  modalEliminar.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    const idAlimento = button.getAttribute('data-id');
    const inputHidden = modalEliminar.querySelector('#idAlimentoEliminar');
    inputHidden.value = idAlimento;
  });
</script>


<script>
  const modalEditar = document.getElementById('modalEditarFecha');
  modalEditar.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const fechaActual = button.getAttribute('data-fecha');

    const inputId = modalEditar.querySelector('#editarIdAlimento');
    const inputFecha = modalEditar.querySelector('#editarNuevaFecha');
    const errorTexto = modalEditar.querySelector('#errorFecha');

    inputId.value = id;
    inputFecha.value = fechaActual;

   
    const hoy = new Date().toISOString().split('T')[0];
    inputFecha.setAttribute('min', hoy);


    errorTexto.classList.add('d-none');
    inputFecha.classList.remove('is-invalid');
  });


  modalEditar.querySelector('form').addEventListener('submit', function (e) {
    const inputFecha = modalEditar.querySelector('#editarNuevaFecha');
    const errorTexto = modalEditar.querySelector('#errorFecha');

    const fechaSeleccionada = new Date(inputFecha.value);
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0); 

    if (fechaSeleccionada < hoy) {
      e.preventDefault(); 
      errorTexto.classList.remove('d-none');
      inputFecha.classList.add('is-invalid');
    }
  });
</script>




<script>
  $(document).ready(function () {
    
    $(".card form").css({ opacity: 0, marginTop: "20px" })
                   .animate({ opacity: 1, marginTop: "0px" }, 800);

    
    $(".row.justify-content-center").hide().fadeIn(1000);

    
    $(".table").each(function (index) {
      $(this).css({ opacity: 0, transform: "scale(0.95)" })
             .delay(index * 150)
             .animate({ opacity: 1, transform: "scale(1)" }, 600);
    });

    
    $(".btn-mas, .btn-menos").hover(
      function () {
        $(this).css({
          transform: "scale(1.1)",
          boxShadow: "0 3px 8px rgba(0,0,0,0.15)"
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
