<?php
require "base_datos/seguridad.php";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Administrativo | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <?php 
  include "componentes/banner.php"; 
  ?>

  <div class="cont_principal">
    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido">
      <h2>Página de Inicio del Panel</h2>
      <hr class="linea">
      <img src="img/foto_admin.jpg" alt="Panel Administrativo">
    </div>
  </div>

</body>
</html>