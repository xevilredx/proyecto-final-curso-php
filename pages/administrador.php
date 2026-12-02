<?php
    require "../conexionBD.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="../img/favicon.ico">
    <title>PetBay</title>
</head>
<body>

<details open class="advertencia">
    <p>
        ⚠️ ADVERTENCIA: Esta página es solo para administradores, si usted no es un administrador no interactue ni visualice nada de lo que aquí se muestra.
    </p>
</details>

    <header>
        <div class="nombre-pagina">
            <h1>Pet<span class="blue-text">Bay</span></h1>
        </div>
    </header>
    <div class="b-navegacion">
        <nav>
            <ul>
                <li class="list"><a class="link" href="../index.php">Inicio</a></li>
                <li class="list"><a class="link" href="nosotros.html">Nosotros</a></li>
                <li class="list"><a class="link" href="tienda.php">Tienda</a></li>
                <li class="list"><a class="link" href="administrador.php">E̴̢̡̱̼̞̗̳̼̬̭̭͎̪̮̦̫̞̟̝̥͑͛̇͊̍͛̿̾̋̔̇R̷̨̨̛̘̤̼͇͔̱͕͙̟̤̯̙̩̦̖̜̺̺͈̺͍̂̈̑͂̎͐͂͆̀͑̅̈́̈̓͑̽͋͐̇̍́̊̀͜Ṙ̷̲͈͙̗̝̭͎̪̙̤̳̲̖̼͚̞̝͑̋̂͊̃̏̓̓̎̄͑ͅǪ̴̢̛̛̖̪͔͙̦̖̤̖̮̭̮̜̯͈̦͖͚̰̀̐̈́͛́͊̍̓̀͛̑͗͑͘̕̕̚͠ͅͅŖ̸̻̩̥̣̤̳̪̹̣̝̥̖̺͗̕͝͠ͅ</a></li>
            </ul>
        </nav>
    </div>
<!-- INICIO DE CONTENIDO -->

    <section class="seccion">
        <h2>OPCIONES DE ADMINISTRADOR | Agregar Producto</h2>
        <section class="seccion">

    <form class="form-contactanos" action="../conexionBD.php" method="POST">
            <!-- FIELDSET SIRVE PARA SEPARAR UN FORMULARIO EN VARIAS PARTES -->
            <fieldset>
                <!-- LEGEND SIRVE PARA PONERLE UN TITULO A CADA PARTE DEL FORMULARIO SEPARADA POR EL FIELDSET -->
                <legend>REGISTRAR PRODUCTO</legend>
                <div>
                <label for="nombre">Nombre: </label>
                <!-- NOTA: El name="asdasd" es muy importante, si no lo pones no lo reconocerá el editar!!! -->
                <input type="text" id="nombre" name="nombre">
                </div>

                <div>
                <label for="imagen">Dirección de Imagen: </label>
                <input type="text" id="imagen" name="imagen">
                </div>

                <div>
                <label for="descripcion">Descripción: </label>
                <textarea name="descripcion" id="descripcion"></textarea>
                </div>

                <div>
                <label for="precio">Precio: </label>
                <input type="text" id="precio" name="precio" placeholder="">
                </div>
                
            </fieldset>
        <button type="submit" class="agregar-carrito-btn">REGISTRAR peMASCOTA</button>
    </form>

</section>
    </section>






   <section class="seccion">
        <h2>OPCIONES DE ADMINISTRADOR | Productos</h2>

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
<!-- -------------------------------------------SECCION DE MASCOTAS----------------------------------------------------------------- -->
        <div class="productos">

        <?php   foreach($mascotas as $mascota){     ?>
            <div class="product-1 product-hor">
                <img src="<?php echo $mascota["imagen"] ?>" alt="Error, el perrito ya no existe">
                <div class="blue-box">
                    <h3><?php   echo $mascota["nombre"] ?></h3>
                    <p><?php    echo $mascota["descripcion"]   ?></p>
                    <p class="precio">$<?php echo $mascota["precio"] ?></p>
                    <a class="link agregar-carrito-btn" href="editar.php?id=<?php   echo $mascota["id"]  ?>">EDITAR</a>
                    <a class="link agregar-carrito-btn sacrificar-mascota" href="../conexionBD.php?eliminar=<?php   echo $mascota["id"]  ?>">SACRIFICAR</a>
                </div>
            </div>
        <?php   }     ?>

        </div>
    </section>
<!-- ------------------------------------------------------------------------------------------------------------------------------- -->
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

<!-- FIN DE CONTENIDO -->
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
</body>
</html>