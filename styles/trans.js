<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
