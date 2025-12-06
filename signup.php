<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles/body.css"> 
  <link rel="stylesheet" href="styles/buttons.css">
  <link rel="stylesheet" href="styles/signup.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="styles/trans.js"></script>
</head>


<?php include 'header.php'; ?>

<body class="bg-glass d-flex flex-column min-vh-100">



 <main class="flex-grow-1 d-flex justify-content-center align-items-center mt-5">
  <div class="signup-card p-4 rounded-4 shadow mb-5" style="max-width: 500px; width: 100%;">
    <h2 class="text-center mb-4">Registro de Usuario</h2>

    <form id="signupForm" action="registrar_refri.php" method="post" onsubmit="return validarForma()">
      
      <div class="mb-3">
        <label for="usuario" class="form-label">Usuario</label>
        <input type="text" class="form-control" id="usuario" name="usuario" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
      </div>

      <div class="mb-3">
        <label for="confirmPassword" class="form-label">Confirmar Contraseña</label>
        <input type="password" class="form-control" id="confirmPassword" required>
      </div>

      <div class="mb-3">
        <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#refriModal">
          Agregar Refrigerador
        </button>
      </div>

      <div id="refriList" class="mb-3">
        <h5>Refrigeradores:</h5>
        <div id="refriItems"></div>
      </div>

      <label id="errorRefris" class="text-danger d-none">Debe agregar al menos un refrigerador.</label><br>
      <label id="errorDuplicado" class="text-danger d-none">No puede haber refrigeradores con el mismo nombre.</label>

      <input type="hidden" id="refriData" name="refrigeradores">

      <div class="mt-3">
        <button type="submit" class="btn btn-dark">Registrarse</button>
      </div>
    </form>
  </div>
  </main>


  <div class="modal fade" id="refriModal" tabindex="-1" aria-labelledby="refriModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Agregar Refrigerador</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <label for="refriInput" class="form-label">Nombre del Refrigerador</label>
          <input type="text" class="form-control" id="refriInput">
          <label id="refriError" class="form-label text-danger d-none">Nombre inválido. No puede estar vacío ni contener etiquetas HTML.</label>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-dark" onclick="agregarRefri()">Agregar</button>
        </div>
      </div>
    </div>
  </div>

<?php include 'footer.php'; ?>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('refriModal');

    modal.addEventListener('hidden.bs.modal', function () {
      
      setTimeout(() => {  
        const anyOpenModals = document.querySelector('.modal.show');
        const anyOpenOffcanvas = document.querySelector('.offcanvas.show');

        
        if (!anyOpenModals && !anyOpenOffcanvas) {
          document.querySelectorAll('.modal-backdrop, .offcanvas-backdrop').forEach(el => el.remove());
          document.body.classList.remove('modal-open');
        }
      }, 200); 
    });
  });
</script>


  <script>
    const refrigeradores = [];

    function contieneHTML(texto) {
      const regex = /<[^>]*>/g;
      return regex.test(texto);
    }

    function hayDuplicados(arr) {
      const nombres = arr.map(e => e.toLowerCase().trim());
      const set = new Set(nombres);
      return set.size !== nombres.length;
    }

    function agregarRefri() {
      const refriInput = document.getElementById("refriInput");
      const errorLabel = document.getElementById("refriError");
      const nombre = refriInput.value.trim();

      if (!nombre || contieneHTML(nombre)) {
        errorLabel.classList.remove("d-none");
        return;
      }

      errorLabel.classList.add("d-none");
      refrigeradores.push(nombre);
      refriInput.value = "";
      actualizarLista();

      const modal = bootstrap.Modal.getInstance(document.getElementById('refriModal'));
      modal.hide();
    }

    function eliminarRefri(index) {
      refrigeradores.splice(index, 1);
      actualizarLista();
    }

    function actualizarLista() {
      const contenedor = document.getElementById("refriItems");
      const errorRefris = document.getElementById("errorRefris");
      const errorDuplicado = document.getElementById("errorDuplicado");

      contenedor.innerHTML = "";

      refrigeradores.forEach((nombre, index) => {
        const div = document.createElement("div");
        div.className = "refri-item alert alert-secondary p-2 rounded";
        div.innerHTML = `
          <div class="d-flex justify-content-between align-items-center">
            <span><strong>Nombre:</strong> ${nombre}</span>
            <button class="btn btn-sm btn-danger" onclick="eliminarRefri(${index})">🗑 Eliminar</button>
          </div>
        `;
        contenedor.appendChild(div);
      });

  
      if (refrigeradores.length > 0) {
        errorRefris.classList.add("d-none");
      }

      errorDuplicado.classList.add("d-none");

      
      document.getElementById("refriData").value = JSON.stringify(refrigeradores);
    }

    function validarForma() {
      const usuario = document.getElementById("usuario").value.trim();
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirmPassword").value;
      const errorRefris = document.getElementById("errorRefris");
      const errorDuplicado = document.getElementById("errorDuplicado");

      let esValido = true;

      if (!usuario || contieneHTML(usuario)) {
        alert("Usuario inválido. No puede estar vacío ni contener etiquetas HTML.");
        return false;
      }

      if (!password || contieneHTML(password)) {
        alert("Contraseña inválida. No puede estar vacía ni contener etiquetas HTML.");
        return false;
      }

      if (password !== confirmPassword) {
        alert("Las contraseñas no coinciden.");
        return false;
      }

      
      if (refrigeradores.length === 0) {
        errorRefris.classList.remove("d-none");
        esValido = false;
      } else {
        errorRefris.classList.add("d-none");
      }

      
      if (hayDuplicados(refrigeradores)) {
        errorDuplicado.classList.remove("d-none");
        esValido = false;
      } else {
        errorDuplicado.classList.add("d-none");
      }

      if (!esValido) return false;

      document.getElementById("refriData").value = JSON.stringify(refrigeradores);

      console.log("Formulario válido:");
      console.log("Usuario:", usuario);
      console.log("Password:", password);
      console.log("Refrigeradores:", refrigeradores);

      return true;
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
