<?php
require "conexion.php";

$id_inscripcion = $_GET['id_inscripcion'];

$consulta = "DELETE FROM inscripciones WHERE id_inscripcion = '$id_inscripcion'";
$resultado = mysqli_query($conectar, $consulta);

if ($resultado) {
  echo '
  <script>
    alert("Se eliminó correctamente el dato seleccionado");
    location.href = "../ver_inscripciones.php";
  </script>';
} else {
  echo "No se eliminó correctamente este dato";
}
?>