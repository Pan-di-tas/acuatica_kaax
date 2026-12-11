<?php
require "base_datos/seguridad.php";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ver Inscripciones | Acuática KAAX</title>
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

    <div class="cont_contenido_auto">
      <h2>Ver Inscripciones</h2>
      <hr class="linea">
      <div class="btn1">
        <a href="inscripciones.php">&lt;&lt; Regresar</a>
      </div>

      <?php
      require "base_datos/conexion.php";

      $datos = "SELECT * FROM inscripciones ORDER BY id_inscripcion DESC";
      $resultado = mysqli_query($conectar, $datos);

      if (mysqli_num_rows($resultado) == 0) {
        echo "<p class='sin_datos'>No hay inscripciones registradas.</p>";
      } else {
      ?>

      <table class="tabladatos1">
        <tr>
          <th>ID</th>
          <th>Tutor</th>
          <th>Telefono</th>
          <th>Direccion</th>
          <th>Estudiante</th>
          <th>Nivel</th>
          <th>Alergias</th>
          <th>Recibo</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
        <tr>
          <td><?php echo $fila['id_inscripcion']; ?></td>
          <td class="celda_izq"><?php echo $fila['nombre_tutor']; ?></td>
          <td class="celda izq"><?php echo $fila['telefono']; ?></td>
          <td class="celda izq"><?php echo $fila['direccion']; ?></td>
          <td class="celda_izq">
            <?php echo $fila['nombre_estudiante']; ?><br>
            Sexo: <?php echo $fila['sexo']; ?><br>
            Edad: <?php echo $fila['edad']; ?> años
          </td>
          <td><?php echo $fila['nivel_curso']; ?></td>
          <td><?php echo $fila['alergias']; ?></td>
          <td>
            <a href="<?php echo $fila['recibo']; ?>" target="_blank" class="btn_pdf">Ver recibo</a>
          </td>
          <td>
            <a href="#" class="btn_borrar" onclick="validar('base_datos/eliminar_inscripcion.php?   id_inscripcion=<?php echo $fila['id_inscripcion']; ?>'); return false;">Eliminar</a>
          </td>
        </tr>
        <?php
        }
        ?>
      </table>

      <?php
      }
      ?>

      <br><br>
    </div>
  </div>

  <script>
    function validar(url) {
      var eliminar = confirm("¿Realmente deseas eliminar el dato?");

      if (eliminar == true) {
        window.location = url;
      }
    }
  </script>

</body>
</html>