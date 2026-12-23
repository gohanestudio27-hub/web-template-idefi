<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login</title>


  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cal+Sans&family=Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lexend+Deca:wght@100..900&family=Martian+Mono:wght@100..800&family=Special+Gothic+Condensed+One&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="ASSETS/CSS/sesion-page.css">


</head>
<body>

<header>
<h1>Administración de tu sitio web</h1>
</header>

<h2 id="h2_text">Se requiere que inicie sesión para acceder a la página del administrador</h2>

<main>

<section class="login_space">

<form method="POST" action="/login">

<div id="user_name input">
<label>
  Nombre de administrador:
</label>
<inpu>
  <input type="text" name="admin_user_name" minlength="1" placeholder="Nombre" required>
</inpu>
</div>

<div id="password_space">
<label>
  Escriba su contraseña aquí:
</label>
<input type="password" name="password" minlength="8" placeholder="contraseña" required>
<a href="  ">Olvidaste tu contraseña</a>
</div>

<button type="submit" id="submit_button">Iniciar sesión</button>

</form>

</section>
</main>

  <div id="return_main_page">
  <button type="button" id="main_page">Ir a la página principal</button> 
  </div>

  
</body>
</html>
