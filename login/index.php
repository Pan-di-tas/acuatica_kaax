<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso Panel | Acuática KAAX</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="cont_login">
    <h1>Acuática KAAX</h1>
  </div>

  <div class="cont_form1">
    <form action="base_datos/verificar.php" method="post">
      <h2>Acceso Panel Administrativo</h2>

      <input type="text" name="usuario" class="elementos" placeholder="Usuario">
      <br>
      <input type="password" name="contrasena" class="elementos" placeholder="Contraseña">
      <br>
      <button type="submit" class="btn_validar">Entrar</button>
    </form>
  </div>

</body>
</html>