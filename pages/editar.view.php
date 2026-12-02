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
    <h2>Editar datos de <s>Producto</s>Mascota</h2>

    <form class="form-contactanos" action="editar.php?id=<?php  echo $mascota["id"] ?>" method="POST">
            <!-- FIELDSET SIRVE PARA SEPARAR UN FORMULARIO EN VARIAS PARTES -->
            <fieldset>
                <!-- LEGEND SIRVE PARA PONERLE UN TITULO A CADA PARTE DEL FORMULARIO SEPARADA POR EL FIELDSET -->
                <legend>MODIFICAR DATOS</legend>
                <div>
                <label for="nombre">Nombre: </label>
                <!-- NOTA: El name="asdasd" es muy importante, si no lo pones no lo reconocerá el editar!!! -->
                <input type="text" id="nombre" name="nombre" value="<?php  echo $mascota["nombre"] ?>">
                </div>

                <div>
                <label for="imagen">Dirección de Imagen: </label>
                <input type="text" id="imagen" name="imagen" placeholder="" value="<?php  echo $mascota["imagen"] ?>">
                </div>

                <div>
                <label for="descripcion">Descripción: </label>
                <textarea name="descripcion" id="descripcion"><?php  echo $mascota["descripcion"] ?></textarea>
                </div>

                <div>
                <label for="precio">Precio: </label>
                <input type="text" id="precio" name="precio" placeholder="" value="<?php  echo $mascota["precio"] ?>">
                </div>
                
            </fieldset>
        <button type="submit" class="agregar-carrito-btn">ACTUALIZAR DATOS</button>

        <div class="categoria-item">
            <a href="administrador.php" class="boton-volver">Volver</a>
        </div>
    </form>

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