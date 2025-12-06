<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/header.css"> 
</head>
<body>

  <nav class="navbar navbar-expand-lg fixed-top navbar-custom">
    <div class="container-fluid">
    
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="assets\images\logo.png" alt="Logo" class="logo me-3">
        <!--<span class="fw-bold"></span>-->
      </a>

      <button class="btn btn-outline-secondary ms-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <div class="offcanvas offcanvas-end" tabindex="-100" id="sidebar" aria-labelledby="sidebarLabel">
        <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarLabel">Menú</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="signup.php">SignUP</a>
        </li>
      </ul>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('sidebar');

    sidebar.addEventListener('hidden.bs.offcanvas', function () {
      setTimeout(() => {
        const isOffcanvasOpen = document.querySelector('.offcanvas.show');
        
        if (!isOffcanvasOpen) {
          document.querySelectorAll('.offcanvas-backdrop').forEach(el => el.remove());
          document.body.classList.remove('offcanvas-backdrop');
          document.body.classList.remove('modal-open'); // Por si quedó por error
        }
      }, 200);
    });
  });
</script>

</body>
</html>
