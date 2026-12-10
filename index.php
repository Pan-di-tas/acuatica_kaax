<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acuática KAAX | Escuela de Natación</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <div class="cont_banner">
    <div class="ancho centro">
      <h1>Acuática <span class="txt_rojo">KAAX</span></h1>
      <p class="slogan"><i>¡Donde nacen los nadadores!</i></p>
      <p class="sub_banner">
        Escuela de natación para bebés, niños y adultos en Mérida, Yucatán.<br>
        Instructores certificados y un ambiente seguro y divertido.
      </p>
      <div class="cont_btn_banner">
        <a href="inscripcion.php" class="btn_rojo">Inscríbete ahora</a>
        <a href="#nosotros" class="btn_borde">Conócenos</a>
      </div>
    </div>
  </div>

  <div id="nosotros" class="seccion_blanca">
    <div class="ancho">
      <h2 class="titulo_seccion">¿Quiénes somos?</h2>
      <hr class="linea_roja">
      <p class="texto_intro">
        <b>Acuática KAAX</b> es una escuela de natación dedicada a la enseñanza acuática desde los 6 meses hasta adultos.
        Nuestro objetivo es que cada alumno desarrolle seguridad en el agua, buena técnica y amor por el deporte.
      </p>
      <div class="fila_tarjetas">
        <div class="tarjeta_4">
          <h3>Matronatación</h3>
          <p>Estimulación acuática para bebés en un ambiente cálido, seguro y con actividades divertidas.</p>
        </div>
        <div class="tarjeta_4">
          <h3>Niños y jóvenes</h3>
          <p>Programas por edad y nivel: desde perder el miedo al agua hasta perfeccionar los cuatro estilos.</p>
        </div>
        <div class="tarjeta_4">
          <h3>Adultos</h3>
          <p>Nunca es tarde para aprender desde cero, vencer el miedo al agua y nadar con confianza.</p>
        </div>
        <div class="tarjeta_4">
          <h3>Personalizadas</h3>
          <p>Sesiones enfocadas en tu ritmo para mejorar respiración, técnica de brazada y resistencia.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="seccion_celeste">
    <div class="ancho">
      <h2 class="titulo_seccion">Nuestros valores</h2>
      <hr class="linea_roja">
      <div class="col_valores">
        <div class="item_valor"><b>Felicidad:</b> aprender nadando y disfrutar cada clase.</div>
        <div class="item_valor"><b>Seguridad:</b> cada sesión se imparte bajo protocolos de prevención y supervisión constante.</div>
        <div class="item_valor"><b>Disciplina:</b> la constancia es la base del progreso dentro de la alberca.</div>
        <div class="item_valor"><b>Respeto:</b> hacia los compañeros, instructores y las instalaciones.</div>
        <div class="item_valor"><b>Compromiso:</b> acompañamos a cada alumno en todo su desarrollo acuático.</div>
      </div>
      <div class="col_logo_valores centro">
        <img src="img/logo.png" alt="Logo Acuática KAAX">
      </div>
    </div>
  </div>

  <div class="seccion_blanca">
    <div class="ancho">
      <h2 class="titulo_seccion">Nuestro equipo en acción</h2>
      <hr class="linea_roja">
      <p class="texto_intro">
        Somos una comunidad que comparte el amor por el agua: instructores, papás, niños y adultos entrenando juntos.
      </p>
      <div class="fila_fotos">
        <div class="caja_foto">
          <img src="img/foto1.jpg" alt="Clases infantiles">
          <p>Clases infantiles</p>
        </div>
        <div class="caja_foto">
          <img src="img/foto2.jpg" alt="Entrenamiento juvenil">
          <p>Entrenamiento</p>
        </div>
        <div class="caja_foto">
          <img src="img/foto3.jpg" alt="Seguridad acuática">
          <p>Entrenando con seguridad</p>
        </div>
        <div class="caja_foto">
          <img src="img/foto4.jpg" alt="Matronatación">
          <p>Matronatación</p>
        </div>
      </div>
      <div class="cont_video centro">
        <h3 class="subtitulo_azul">Conoce nuestras instalaciones</h3>
        <iframe class="video_escuela" src="https://www.youtube.com/embed/PfoTJnvd8mk?si=hpAlZJuDDpZIYuwj" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
    </div>
  </div>

  <div id="horarios" class="seccion_celeste">
    <div class="ancho">
      <h2 class="titulo_seccion">Niveles, horarios y mensualidades</h2>
      <hr class="linea_roja">

      <table class="tabla_publica">
        <tr>
          <th>Nivel del curso</th>
          <th>Edades</th>
          <th>Días disponibles</th>
          <th>Horario</th>
          <th>Mensualidad</th>
        </tr>
        <tr>
          <td>Matronatación</td>
          <td>6 meses a 3 años</td>
          <td>Martes y Jueves</td>
          <td>9:00 am - 11:00 am</td>
          <td>$850 MXN</td>
        </tr>
        <tr>
          <td>Principiante</td>
          <td>4 a 12 años</td>
          <td>Lunes, Miércoles y Viernes</td>
          <td>4:00 pm - 6:00 pm</td>
          <td>$950 MXN</td>
        </tr>
        <tr>
          <td>Intermedio</td>
          <td>8 a 15 años</td>
          <td>Lunes, Miércoles y Viernes</td>
          <td>5:00 pm - 7:00 pm</td>
          <td>$1,050 MXN</td>
        </tr>
        <tr>
          <td>Avanzado</td>
          <td>12 años en adelante</td>
          <td>Martes, Jueves y Sábado</td>
          <td>6:00 pm - 8:00 pm</td>
          <td>$1,150 MXN</td>
        </tr>
        <tr>
          <td>Adultos</td>
          <td>18 años en adelante</td>
          <td>Lunes a Viernes</td>
          <td>7:00 am - 9:00 am / 7:00 pm - 9:00 pm</td>
          <td>$1,100 MXN</td>
        </tr>
      </table>
    </div>
  </div>

  <div class="seccion_blanca">
    <div class="ancho">
      <h2 class="titulo_seccion">Requisitos de inscripción</h2>
      <hr class="linea_roja">

      <div class="fila_tarjetas">
        <div class="tarjeta_2">
          <h3>Equipo necesario</h3>
          <ul>
            <li>Traje de baño (licra deportiva)</li>
            <li>Gorra de natación</li>
            <li>Goggles (lentes de natación)</li>
            <li>Sandalias antiderrapantes y toalla</li>
          </ul>
        </div>
        <div class="tarjeta_2">
          <h3>Documentos y proceso</h3>
          <ul>
            <li>Llenar la solicitud de inscripción en línea</li>
            <li>Subir foto o PDF del recibo de pago</li>
            <li>Indicar alergias o condiciones médicas del alumno</li>
            <li>Evaluación de nivel el primer día de clase</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div id="ubicacion" class="seccion_celeste">
    <div class="ancho">
      <h2 class="titulo_seccion">¿Dónde estamos?</h2>
      <hr class="linea_roja">
      <p class="texto_intro">
        <b>Calle 97 No. 678 x 148, Fracc. Los Héroes,
        Mérida, Yucatán.</b><br>
        Horarios de atención: Lunes a Viernes de 8:00 a 20:00 hrs · Sábados de 8:00 a 14:00 hrs.
      </p>
      <div class="cont_mapa">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d238367.84515832434!2d-89.7817744286433!3d21.012767563774656!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f567b5b7654cf5b%3A0x315cb35c92daccff!2sAcu%C3%A1tica%20May!5e0!3m2!1ses!2sus!4v1796847176625!5m2!1ses!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
    </div>
  </div>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>