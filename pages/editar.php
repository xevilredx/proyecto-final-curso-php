<?php
    $host = 'localhost';
    $dbname = 'petbay';
    $username = "root";
    $password = "";

    try{
        $conexion = new PDO("mysql:host=localhost;dbname=$dbname", $username, $password);

        if(isset($_GET["id"])){

            $id = $_GET["id"];

            $sql = "SELECT * FROM mascotas WHERE id = :id";
            $resultados = $conexion->prepare($sql);
            $resultados -> execute([":id" => $id]);
            $mascota = $resultados->fetch();

            if($_SERVER["REQUEST_METHOD"] == "POST"){
                $nombre = $_POST["nombre"];
                $imagen = $_POST["imagen"];
                $descripcion = $_POST["descripcion"];
                $precio = $_POST["precio"];

                $sql = "UPDATE mascotas SET nombre = :nombre, imagen = :imagen, descripcion = :descripcion, precio = :precio WHERE id = :id";

                $resultados = $conexion -> prepare($sql);

                $resultados -> execute([
                    "nombre" => $nombre,
                    "imagen" => $imagen,
                    "descripcion" => $descripcion,
                    "precio" => $precio,
                    "id" => $id
                ]);


                header("Location: administrador.php");
            }

        }else{
            echo "ERROR: Mascota no encontrada<br><br>";
        }



    }catch(PDOException $error){
        echo "Error: " . $error->getMessage();
    }

    require "editar.view.php"
?>