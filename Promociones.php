<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Promociones | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

  <?php 
  include "componentes/cabecera.php"; 
  ?>

  <div id="promociones" class="seccion_blanca">
    <div class="ancho">
      <h2 class="titulo_seccion">Promociones</h2>
      <hr class="linea_roja">

      <div class="fila_tarjetas">
        <div class="tarjeta_2">
          <h3>Hermanos o pareja <span class="txt_rojo">20% OFF</span></h3>
          <p>Inscribe a dos o más personas juntas y obtén 20% de descuento en la primera mensualidad.</p>
          <a href="inscripcion.php" class="btn_promo">Inscribirme</a>
        </div>

        <div class="tarjeta_2">
          <h3>Pago trimestral <span class="txt_rojo">15% OFF</span></h3>
          <p>Al pagar 3 meses por adelantado en cualquier nivel te damos 15% de descuento directo.</p>
          <a href="inscripcion.php" class="btn_promo">Inscribirme</a>
        </div>
      </div>
    </div>
  </div>

  <?php 
  include "componentes/pie.php"; 
  ?>

</body>
</html>