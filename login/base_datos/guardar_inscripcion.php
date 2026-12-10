<?php
require "conexion.php";

$nombre_tutor = $_POST['nombre_tutor'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$nivel_curso = $_POST['nivel_curso'];
$nombre_estudiante = $_POST['nombre_estudiante'];
$sexo = $_POST['sexo'];
$edad = $_POST['edad'];
$alergias = $_POST['alergias'];

$nombre_archivo = $_FILES['recibo']['name'];
$nombre_temp = $_FILES['recibo']['tmp_name'];
$tipo = $_FILES['recibo']['type'];
$peso = $_FILES['recibo']['size'];

date_default_timezone_set('America/Merida');
$fechahora = date('YmdHis');
$sufijo = bin2hex(random_bytes(8));
$nombre_unico = $fechahora . '-' . $sufijo . '-' . $nombre_archivo;

$ruta_servidor = "../recibos/" . $nombre_unico;
$ruta_bd = "recibos/" . $nombre_unico;

if ($peso > 5000000) {
  echo '
  <script>
    alert("El archivo es demasiado grande (máximo 5 MB).");
    window.history.go(-1);
  </script>';
  exit();
}

if ($tipo == "image/jpeg" || $tipo == "image/jpg" || $tipo == "image/png" || $tipo == "image/gif" || $tipo == "application/pdf") {
  move_uploaded_file($nombre_temp, $ruta_servidor);
} else {
  echo '
  <script>
    alert("Solo se permiten imágenes o archivos PDF.");
    window.history.go(-1);
  </script>';
  exit();
}

$insertar = "INSERT INTO inscripciones (nombre_tutor, direccion, telefono, nivel_curso, nombre_estudiante, sexo, edad, alergias, recibo)
VALUES ('$nombre_tutor', '$direccion', '$telefono', '$nivel_curso', '$nombre_estudiante', '$sexo', '$edad', '$alergias', '$ruta_bd')";

$query = mysqli_query($conectar, $insertar);

if ($query) {
  echo '
  <script>
    alert("Se guardaron correctamente los datos.");
    location.href = "../agregar_inscripcion.php";
  </script>';
} else {
  echo '
  <script>
    alert("No se guardó correctamente.");
    location.href = "../agregar_inscripcion.php";
  </script>';
}
?>