<?php
    $host = 'localhost';
    $dbname = 'petbay';
    $username = "root";
    $password = "";

    try{
        $conexion = new PDO("mysql:host=localhost;dbname=$dbname", $username, $password);

        $pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
        $mascotasPorPagina = 8;

        $inicio = ($pagina > 1) ? ($pagina * $mascotasPorPagina - $mascotasPorPagina) : 0;

        // MOSTRAR mascotas------------------------------------------------------------------------------------------------------
        $mascotas = $conexion -> prepare("SELECT SQL_CALC_FOUND_ROWS * FROM mascotas LIMIT $inicio, $mascotasPorPagina");

        $mascotas -> execute();
        $mascotas = $mascotas -> fetchAll();

        // Total de mascotas para la paginación
        $totalMascotas = $conexion -> query("SELECT FOUND_ROWS() as total");
        $totalMascotas = $totalMascotas -> fetch()["total"];

        // Numero de páginas
        $numeroPaginas = ceil($totalMascotas/$mascotasPorPagina);


        // ELIMINAR mascotas------------------------------------------------------------------------------------------------------
        if(isset($_GET["eliminar"])){
            $id = $_GET["eliminar"];

            $sql = "DELETE FROM mascotas WHERE id = :id";
            $resultados = $conexion->prepare($sql);
            $resultados->execute([":id" => $id]);
            header("Location: pages/administrador.php");
        }

        // CREAR mascotas
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $nombre = $_POST["nombre"];
            $imagen = $_POST["imagen"];
            $descripcion = $_POST["descripcion"];
            $precio = $_POST["precio"];

            $sql = "INSERT INTO mascotas VALUES(null, :nombre, :imagen, :descripcion, :precio)";

            $resultados = $conexion -> prepare($sql);
            $resultados -> execute([
                ":nombre" => $nombre,
                ":imagen" => $imagen,
                ":descripcion" => $descripcion,
                ":precio" => $precio
            ]);

            header("Location: pages/administrador.php"); //NOTA: Recuerdar que como está dentro de una carpeta, la ruta es pages/...
        }
        


        
    }catch(PDOException $error){
        echo "Error: " . $error->getMessage();
    }

    //require "index.view.php";
?>