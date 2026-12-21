<!DOCTYPE html>
<html lang="en">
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
<nav>
  <button type="button" id="main_page_nav">Ir a la página principal</button> 
</nav>

</header>

<h2 id="h2_text">Se requiere que inicie sesión para acceder a la página del administrador</h2>

<main>

<section class="login_space">

<form method="POST" action="index.php/">

<label>
  Escriba su contraseña aquí:
</label>
<input type="password" minlength="8" placeholder="contraseña" required>
<a href="  ">Olvidaste tu contraseña</a>
<button type="button">Cambiar contraseña</button>
<button type="submit">Iniciar sesión</button>



</form>

</section>


</main>

  
</body>
</html>
