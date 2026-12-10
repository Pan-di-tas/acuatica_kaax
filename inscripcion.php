<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solicitud de Inscripción | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <div class="seccion_celeste">
    <div class="ancho">
      <h2 class="titulo_seccion">Solicitud de Inscripción</h2>
      <hr class="linea_roja">
      <p class="texto_intro">Completa los datos del tutor y del estudiante, y adjunta el comprobante de pago (imagen o PDF).</p>

      <div class="caja_formulario">
        <form id="form_inscripcion" action="guardar_solicitud.php" method="post" enctype="multipart/form-data" name="formulario_inscripcion_principal">
          <h3 class="sub_form">Datos del Tutor</h3>
          <label class="etiqueta_form">Nombre del tutor:</label>
          <input type="text" id="nombre_tutor" name="nombre_tutor" class="campo_texto" placeholder="Escribe el nombre completo del tutor">
          <label class="etiqueta_form">Dirección:</label>
          <input type="text" id="direccion" name="direccion" class="campo_texto" placeholder="Calle, número y colonia">
          <label class="etiqueta_form">Teléfono (10 dígitos):</label>
          <input type="text" id="telefono" name="telefono" class="campo_texto" placeholder="9991234567" maxlength="10">
          <h3 class="sub_form">Datos del Estudiante</h3>
          <label class="etiqueta_form">Nombre del estudiante:</label>
          <input type="text" id="nombre_estudiante" name="nombre_estudiante" class="campo_texto" placeholder="Nombre completo del alumno">
          <label class="etiqueta_form">Nivel de curso:</label>
          <select id="nivel_curso" name="nivel_curso" class="campo_texto">
            <option value="">-- Selecciona un nivel --</option>
            <option value="Matronatación">Matronatación</option>
            <option value="Principiante">Principiante</option>
            <option value="Intermedio">Intermedio</option>
            <option value="Avanzado">Avanzado</option>
            <option value="Adultos">Adultos</option>
          </select>
          <div class="fila_dos_campos">
            <div class="mitad_campo">
              <label class="etiqueta_form">Edad:</label>
              <input type="number" id="edad" name="edad" class="campo_texto" placeholder="Ej. 10" min="1" max="90">
            </div>
            <div class="mitad_campo">
              <label class="etiqueta_form">Sexo:</label>
              <div class="cont_radios">
                <input type="radio" id="sex_m" name="sexo" class="radio_sexo" value="Masculino">
                <label for="sex_m">Masculino</label>

                <input type="radio" id="sex_f" name="sexo" class="radio_sexo" value="Femenino">
                <label for="sex_f">Femenino</label>
              </div>
            </div>
          </div>
          <label class="etiqueta_form">Alergias o padecimientos:</label>
          <textarea id="alergias" name="alergias" class="campo_textarea" placeholder="Escribe si tiene alguna alergia (o escribe Ninguna)"></textarea>
          <label class="etiqueta_form">Foto o PDF del recibo de pago:</label>
          <input type="file" id="recibo" name="recibo" class="campo_file">
          <button id="btn_validar" type="button" class="btn_enviar_form">Enviar Solicitud</button>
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

      if (!/^[0-9]{10}$/.test($("#telefono").val())) {
        alert("El teléfono debe tener 10 números");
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

      if ($("#edad").val().trim() == "") {
        alert("Escribe la edad del estudiante");
        $("#edad").focus();
        return 0;
      }

      if (!$(".radio_sexo").is(":checked")) {
        alert("Selecciona el sexo del estudiante");
        $(".radio_sexo").first().focus();
        return 0;
      }

      if ($("#recibo").val() == "") {
        alert("Sube la foto o PDF del recibo de pago");
        $("#recibo").focus();
        return 0;
      }

      else{
        document.formulario_inscripcion_principal.submit();
      }

    });
  </script>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>