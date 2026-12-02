<?php
    require "conexionBD.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <title>PetBay</title>
</head>
<body>
    <header>
        <div class="nombre-pagina">
            <h1>Pet<span class="blue-text">Bay</span></h1>
        </div>
    </header>
    <div class="b-navegacion">
        <nav>
            <ul>
                <li class="list"><a class="link" href="#">Inicio</a></li>
                <li class="list"><a class="link" href="./pages/nosotros.html">Nosotros</a></li>
                <li class="list"><a class="link" href="./pages/tienda.php">Tienda</a></li>
                <li class="list"><a class="link" href="./pages/administrador.php">E̴̢̡̱̼̞̗̳̼̬̭̭͎̪̮̦̫̞̟̝̥͑͛̇͊̍͛̿̾̋̔̇R̷̨̨̛̘̤̼͇͔̱͕͙̟̤̯̙̩̦̖̜̺̺͈̺͍̂̈̑͂̎͐͂͆̀͑̅̈́̈̓͑̽͋͐̇̍́̊̀͜Ṙ̷̲͈͙̗̝̭͎̪̙̤̳̲̖̼͚̞̝͑̋̂͊̃̏̓̓̎̄͑ͅǪ̴̢̛̛̖̪͔͙̦̖̤̖̮̭̮̜̯͈̦͖͚̰̀̐̈́͛́͊̍̓̀͛̑͗͑͘̕̕̚͠ͅͅŖ̸̻̩̥̣̤̳̪̹̣̝̥̖̺͗̕͝͠ͅ</a></li>
            </ul>
        </nav>
    </div>

    <div class="banner-principal">
    </div>

    <section class="seccion">
        <h2>Categorías de Mascotas</h2>
        <div class="categorias">
            <div class="categoria-item">
                <img src="./img/MapacheCorporativo.jpg" alt="">
                <a class="link" href="#">Oficina</a>
            </div>
            <div class="categoria-item">
                <img src="./img/WorriedDogMeme.jpg" alt="">
                <a class="link" href="#">Hogar</a>
            </div>
            <div class="categoria-item">
                <img src="./img/CuyCocinado.png" alt="">
                <a class="link" href="#">Cocina</a>
            </div>
        </div>
    </section>

    <section class="seccion-nosotros">
        <div></div>
        <div class="sobre-nosotros">
            <div class="sobre-nosotros-texto">
                <h2>Sobre Nosotros</h2>
                <p>Somos una organización sin fines de lucro (Pero igualmente te cobraremos por los animales) nacida del amor incondicional hacia los animales. Nuestro equipo está formado por voluntarios, amantes de los animales y activistas comprometidos que unen esfuerzos cada día.<br> 
                    Trabajamos incansablemente para rescatar, proteger y brindarles un entorno seguro, lleno de cuidados y cariño, mientras encuentran el hogar definitivo y la familia que tanto merecen.</p>
            </div>
        </div>
    </section>

    <section class="seccion">
        <h2>Nuestros <s>Productos</s> Alegres Animalitos</h2>
        <div class="productos">

        <?php   foreach($mascotas as $mascota){     ?>
            <div class="product-1 product-hor">
                <img src="<?php echo $mascota["imagen"] ?>" alt="Error, el perrito ya no existe">
                <div class="blue-box">
                    <h3><?php   echo $mascota["nombre"] ?></h3>
                    <p><?php    echo $mascota["descripcion"]   ?></p>
                    <p class="precio">$<?php echo $mascota["precio"] ?></p>
                    <a class="link agregar-carrito-btn" href="pages/administrador.php">AGREGAR AL [̸̨͕̱̾E̸̺͐̆̋R̵̗̠̩̈́R̷̙̠͎͊̚Ó̶̡̄͌Ȑ̴̙̈]̸̜͓̟̒</a>
                </div>
            </div>
        <?php   }     ?>

        </div>
    </section>
    
    <section class="paginacion">
      <ul>


        <!-- Establecer cuando el botón de "Anterior" estará deshabilitado -->
        <?php   if($pagina == 1){   ?>
        <!-- Si la pagina es 1, entonces deshabilitamos el botón "<<" -->
        <li class="disabled">&laquo;</li>
        <?php   }else{    ?>
        <!-- Si no es 1, te debe redirigir a la página anterior -->
        <li><a href="?pagina=<?php   echo $pagina-1;  ?>">&laquo;</a></li>
        <?php   }   ?>


        <!-- Para saber cuantos botones crear -->
        <?php for($i=1; $i <= $numeroPaginas; $i++){ ?>
          <?php if($pagina == $i){  ?>
            <li class="active"><a href="?pagina=<?php echo $i  ?>">  <?php  echo $i ?>  </a></li>
          <?php }else{ ?>
            <li><a href="?pagina=<?php echo $i  ?>">  <?php  echo $i ?>  </a></li>
          <?php }  ?>
        <?php } ?>


        <!-- Establecemos cuando el boton de "siguiente" estará habilitado -->
        <?php   if($pagina == $numeroPaginas){   ?>
        <!-- Si la pagina es 1, entonces deshabilitamos el botón "<<" -->
        <li class="disabled">&raquo;</li>
        <?php   }else{    ?>
        <!-- Si no es 1, te debe redirigir a la página anterior -->
        <li><a href="?pagina=<?php   echo $pagina+1;  ?>">&raquo;</a></li>
        <?php   }   ?>

        
      </ul>
    </section>

    <footer>
        <div>
            <div>
                <h3>Categorías</h3>
                <ul>
                    <li class="list"><a class="link" href="#">Cocina</a></li>
                    <li class="list"><a class="link" href="#">Oficina</a></li>
                    <li class="list"><a class="link" href="#">Jardín</a></li>
                    <li class="list"><a class="link" href="#">Cochera</a></li>
                    <li class="list"><a class="link" href="#">Dormitorios</a></li>
                </ul>
            </div>
            <div>
                <h3>Sobre Nosotros</h3>
                <ul>
                    <li class="list"><a class="link" href="#">Nuestra Historia</a></li>
                    <li class="list"><a class="link" href="#">Misión, Visión y Valores</a></li>
                    <li class="list"><a class="link" href="#">Carreras</a></li>
                    <li class="list"><a class="link" href="#">Política de Privacidad</a></li>
                    <li class="list"><a class="link" href="#">Términos del Servicio</a></li>
                </ul>
            </div>
            <div>
                <h3>Soporte</h3>
                <ul>
                    <li class="list"><a class="link" href="#">Preguntas Frecuentes</a></li>
                    <li class="list"><a class="link" href="#">Ayudas en línea</a></li>
                    <li class="list"><a class="link" href="#">Confianza y Segurodad</a></li>
                </ul>
            </div>
        </div>
        <div class="rights">
            <p>Todos los derechos Reservados, TiendaMuebles</p>
        </div>
    </footer>
    <div class="cards-container">
        <div class="card">
            <img src="https://frutas.consumer.es/sites/frutas/files/styles/max_650x650/public/2025-04/uvas.webp.jpg?itok=mlc80HxW" alt="">
            <h2>Uva</h2>
            <p>Descripcion de la uva</p>
            <p><strong>Precio:</strong> S/. 2,5</p>
            <a href="#" class="btn-eliminar btn btn-danger">Eliminar</a>
        </div>
    </div>
</body>
</html>