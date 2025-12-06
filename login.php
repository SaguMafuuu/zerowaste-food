<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/login.css">
    <link rel="stylesheet" href="styles/buttons.css">
    <link rel="stylesheet" href="styles/body.css">
    <link rel="stylesheet" href="styles/footer.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="styles/trans.js"></script>
</head>
    
<body class="bg-glass d-flex flex-column min-vh-100">

    <?php include 'header.php'; ?>

    <main class="flex-grow-1 d-flex justify-content-center align-items-center">
        <div class="frosted-card p-4 rounded-4 shadow">
            <h2 class="text-center text-dark mb-4">Iniciar sesión</h2>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center p-2">
                    Usuario o contraseña incorrectos
                </div>
            <?php endif; ?>

            <form action="verificar_login.php" method="POST">
                <div class="mb-3">
                    <label for="usuario" class="form-label">Usuario</label>
                    <input type="text" id="usuario" name="usuario" class="form-control form-control-lg" required>
                </div>
                <div class="mb-3">
                    <label for="contrasena" class="form-label">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" class="form-control form-control-lg" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 mt-2">Ingresar</button>
            </form>
            <a href="signup.php" class="btn btn-light w-100 mt-2">Registrarse</a>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
  /**
   * Aplica una animación de entrada suave a un selector.
   * @param {string} selector - El selector jQuery del elemento (ej. ".hero-text", "#miCaja").
   * @param {number} duration - Duración en milisegundos (ej. 1000 para 1s).
   */
  function animarEntradaBonita(selector, duration = 1000) {
    $(selector)
      .css({ opacity: 0, marginTop: "30px" })
      .animate({ opacity: 1, marginTop: "0px" }, duration);
  }


  $(document).ready(function() {
    animarEntradaBonita(".hero-text");
    animarEntradaBonita(".alert");
    animarEntradaBonita(".btn");
    
  });
</script>

</body>



</html>
