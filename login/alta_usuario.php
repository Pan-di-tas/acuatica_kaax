<?php
require "base_datos/seguridad.php";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta Usuarios | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/banner.php"; 
  ?>

  <div class="cont_principal">
    <?php 
    include "componentes/menu.php"; 
    ?>

    <div class="cont_contenido_auto">
      <h2>Alta usuarios</h2>
      <hr class="linea">

      <div class="btn1">
        <a href="usuarios.php">&lt;&lt; Regresar</a>
      </div>

      <div class="cont_form2">
        <form id="form_usuario" action="base_datos/guardar_usuario.php" method="post" name="formulario_alta_usuario">

          <input type="text" id="usuario" name="usuario" class="elementos1" placeholder="Nombre del usuario">
          <br>
          <input type="password" id="contrasena" name="contrasena" class="elementos1" placeholder="Contraseña">
          <br>
          <select name="tipo" id="tipo" class="elementos1 tipo">
            <option value="">-- Selecciona tipo de usuario --</option>
            <option value="Administrador">Administrador</option>
            <option value="Recepcion">Recepción</option>
            <option value="Instructor">Instructor</option>
          </select>

          <button id="btn_validar" type="button" class="btn_validar1">Guardar Usuario</button>

        </form>
      </div>
    </div>
  </div>

  <script>
    $("#btn_validar").click(function () {

      if ($("#usuario").val().trim() == "") {
        alert("Escribe tu nombre de usuario");
        $("#usuario").focus();
        return 0;
      }

      if ($("#contrasena").val().trim() == "") {
        alert("Escribe tu contraseña");
        $("#contrasena").focus();
        return 0;
      }

      if ($("#tipo").val() == "") {
        alert("Seleccione el tipo de usuario");
        $("#tipo").focus();
        return 0;
      }

      else{
        document.formulario_alta_usuario.submit();
      }

    });
  </script>

  <br><br>

</body>
</html>