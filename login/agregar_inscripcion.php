<?php
require "base_datos/seguridad.php";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alta de Inscripción | Acuática KAAX</title>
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
      <h2>Alta de Inscripción</h2>
      <hr class="linea">

      <div class="btn1">
        <a href="inscripciones.php">&lt;&lt; Regresar</a>
      </div>

      <div class="cont_form2">
        <form id="form_inscripcion" action="base_datos/guardar_inscripcion.php" method="post" enctype="multipart/form-data" name="formulario_inscripcion">
          <input type="text" id="nombre_tutor" name="nombre_tutor" class="elementos1" placeholder="Nombre del tutor">
          <br>
          <input type="text" id="direccion" name="direccion" class="elementos1" placeholder="Dirección">
          <br>
          <input type="tel" id="telefono" name="telefono" class="elementos1" placeholder="Teléfono (10 dígitos)" maxlength="10">
          <br>
          <select id="nivel_curso" name="nivel_curso" class="elementos1 tipo">
            <option value="">-- Selecciona el nivel de curso --</option>
            <option value="Matronatación">Matronatación</option>
            <option value="Principiante">Principiante</option>
            <option value="Intermedio">Intermedio</option>
            <option value="Avanzado">Avanzado</option>
            <option value="Adultos">Adultos</option>
          </select>
          <br>
          <input type="text" id="nombre_estudiante" name="nombre_estudiante" class="elementos1" placeholder="Nombre del estudiante">
          <br>
          <div class="cont_texto">
            <h3>Sexo del estudiante</h3>
          </div>
          <div class="opcion_sexo">
            <div class="opcion_item">
              <input type="radio" id="sex_m" name="sexo" class="radio_sexo" value="Masculino">
              <label for="sex_m">Masculino</label>
            </div>
            <div class="opcion_item">
              <input type="radio" id="sex_f" name="sexo" class="radio_sexo" value="Femenino">
              <label for="sex_f">Femenino</label>
            </div>
          </div>
          <input type="number" id="edad" name="edad" class="elementos1" placeholder="Edad del estudiante">
          <br>
          <textarea id="alergias" name="alergias" class="elementos1 area_texto" placeholder="Alergias (o escribir Ninguna)"></textarea>
          <br>
          <div class="cont_texto">
            <h3>Recibo de pago (Foto o PDF)</h3>
          </div>
          <input type="file" id="recibo" name="recibo" class="elementos1">
          <br>
          <button id="btn_validar" type="button" class="btn_validar1">Guardar Inscripción</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    $("#btn_validar").click(function () {

      if ($("#nombre_tutor").val().trim() == "") {
        alert("Escribe el nombre del tutor");
        $("#nombre_tutor").focus();
        return 0;
      }

      if ($("#direccion").val().trim() == "") {
        alert("Escribe la dirección");
        $("#direccion").focus();
        return 0;
      }

      if ($("#telefono").val().trim() == "") {
        alert("Escribe el teléfono");
        $("#telefono").focus();
        return 0;
      }

      if ($("#nombre_estudiante").val().trim() == "") {
        alert("Escribe el nombre del estudiante");
        $("#nombre_estudiante").focus();
        return 0;
      }

      if ($("#nivel_curso").val() == "") {
        alert("Selecciona el nivel del curso");
        $("#nivel_curso").focus();
        return 0;
      }

      if (!$(".radio_sexo").is(":checked")) {
        alert("Selecciona el sexo del estudiante");
        $(".radio_sexo").first().focus();
        return 0;
      }

      if ($("#edad").val().trim() == "") {
        alert("Escribe la edad");
        $("#edad").focus();
        return 0;
      }

      if ($("#recibo").val() == "") {
        alert("Sube la foto o PDF del recibo de pago");
        $("#recibo").focus();
        return 0;
      }

      else{
        document.formulario_inscripcion.submit();
      }

    });
  </script>

  <br><br>

</body>
</html>