<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contáctanos | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <div class="seccion_celeste">
    <div class="ancho">
      <h2 class="titulo_seccion">Contáctanos</h2>
      <hr class="linea_roja">

      <div class="col_datos_contacto">
        <a target="_blank" class="dato_linea" href="#"><span class="nada">Telefono:</span> 999 123 4567</a>
        <br><br>
        <a target="_blank" class="dato_linea" href="https://api.whatsapp.com/send/?phone=529991436984&text&type=phone_number&app_absent=0"><span class="nada">WhatsApp:</span> 999 143 6984</a>
        <br><br>
        <a target="_blank" class="dato_linea" href="https://acuaticamay.com"><span class="nada">Correo:</span> contacto@acuaticakaax.com</a>
        <br><br>
        <a target="_blank" class="dato_linea" href="https://www.facebook.com/people/Acu%C3%A1tica-MAY/100058285725835/"><span class="nada">Facebook:</span> Acuatica KAAX</a>
        <br><br>
        <a target="_blank" class="dato_linea" href="https://www.instagram.com/acuatica_may/"><span class="nada">Instagram:</span> @acuaticakaax</a>
        <br><br>
        <p class="slogan_chico" href=""><i>¡Donde nacen los nadadores!</i></p>
        <br>
      </div>

      <div class="col_form_contacto">
        <form id="form_contacto" action="enviar_contacto.php" method="post" name="formulario_contactanos">
          <label class="etiqueta_form">Nombre</label>
          <input type="text" id="nombre" name="nombre" class="campo_texto" placeholder="Tu nombre completo">
          <label class="etiqueta_form">Edad</label>
          <input type="number" name="edad" id="edad" class="campo_texto" placeholder="Tu Edad">
          <label class="etiqueta_form">Correo electrónico</label>
          <input type="email" id="correo" name="correo" class="campo_texto" placeholder="tu@correo.com">
          <label class="etiqueta_form">Mensaje</label>
          <textarea id="mensaje" name="mensaje" class="campo_textarea" placeholder="Escribe tu duda o comentario"></textarea>
          <button id="btn_validar" type="button" class="btn_enviar_form">Enviar mensaje</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    $("#btn_validar").click(function () {

      if ($("#nombre").val().trim() == "") {
        alert("Escribe tu nombre por favor");
        $("#nombre").focus();
        return 0;
      }

      if ($("#correo").val().trim() == "") {
        alert("Escribe tu correo electrónico");
        $("#correo").focus();
        return 0;
      }

      let emailvalido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailvalido.test($("#correo").val())) {
        alert("Escribe un correo electrónico válido");
        $("#correo").focus();
        return 0;
      }

      if ($("#mensaje").val().trim() == "") {
        alert("Escribe un mensaje por favor");
        $("#mensaje").focus();
        return 0;
      }

      else{
        document.formulario_contactanos.submit();
      }

    });
  </script>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>