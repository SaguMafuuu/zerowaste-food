<?php
include 'bd_pdo.php';


$id_user = $_SESSION['id_usuario'];
$alimentos = $pdo->prepare("SELECT * FROM obtener_alimentos_validos(:id_user)");
$alimentos->execute(['id_user' => $id_user]);
$lista = $alimentos->fetchAll(PDO::FETCH_ASSOC);
$notificaciones = [];
$fecha_actual = new DateTime();

foreach ($lista as $fila) {
    $fecha_caducidad = new DateTime($fila["fecha_caducidad"]);
    $dias_diferencia = (int)$fecha_actual->diff($fecha_caducidad)->format('%r%a');

    if ($dias_diferencia >= 1 && $dias_diferencia <= 4) {
        $notificaciones[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/header.css">

  <style>
    .navbar-custom {
    z-index: 1030;
    overflow: visible;
    }

    .dropdown-menu {
      z-index: 9999 !important;
    }

    .btn-outline-dark:hover {
      background-color: #0d3b66;
      color: #fff;
    }

    .logo {
      height: 40px;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg fixed-top navbar-custom shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="assets/images/logo.png" alt="Logo" class="logo me-3">
      </a>

      <div class="d-flex align-items-center ms-auto position-relative">
        <div class="dropdown me-3">
          <button class="btn btn-outline-dark rounded-circle position-relative dropdown-toggle"
                  type="button"
                  id="dropdownNotificaciones"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                  title="Notificaciones">
            <i class="bi bi-bell-fill" style="font-size: 1.5rem; color: #0d3b66;"></i>
            <?php if (count($notificaciones) > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= count($notificaciones) ?>
              </span>
            <?php endif; ?>
          </button>

          <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownNotificaciones">
            <li class="dropdown-header">Alimentos por caducar</li>
            <?php if (count($notificaciones) > 0): ?>
              <?php foreach ($notificaciones as $n): ?>
                <li>
                  <span class="dropdown-item small">
                    <?= htmlspecialchars($n['nombre']) ?> (<?= $n['fecha_caducidad'] ?>)
                  </span>
                </li>
              <?php endforeach; ?>
            <?php else: ?>
              <li><span class="dropdown-item small text-muted">Sin notificaciones</span></li>
            <?php endif; ?>
          </ul>
        </div>

      
        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
    </div>
  </nav>

  
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sidebar" aria-labelledby="sidebarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="sidebarLabel">Menú</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="registrar_super.php">Registrar Super</a></li>
        <li class="nav-item"><a class="nav-link" href="inventario_refri.php">Inventario en Refri</a></li>
        <li class="nav-item"><a class="nav-link" href="revision_receta.php">Revisar Recetas</a></li>
        <li class="nav-item"><a class="nav-link" href="recetas.php">Recomendaciones</a></li>
        <li class="nav-item"><a class="nav-link" href="perfil.php">Perfil</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar Sesión</a></li>
        
      </ul>
    </div>
  </div>

  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const dropdownBtn = document.querySelector('#dropdownNotificaciones');
      if (dropdownBtn) {
        dropdownBtn.addEventListener('click', function (e) {
          const dropdown = bootstrap.Dropdown.getOrCreateInstance(dropdownBtn);
          dropdown.toggle();
        });
      }

      const sidebar = document.getElementById('sidebar');
      sidebar.addEventListener('hidden.bs.offcanvas', function () {
        setTimeout(() => {
          const isOffcanvasOpen = document.querySelector('.offcanvas.show');
          if (!isOffcanvasOpen) {
            document.querySelectorAll('.offcanvas-backdrop').forEach(el => el.remove());
            document.body.classList.remove('offcanvas-backdrop', 'modal-open');
          }
        }, 200);
      });
    });
  </script>
</body>
</html>
