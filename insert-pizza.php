<?php
session_start();//aseguramos de que la sesion comienza, si no esta iniciada la inicia

if (!isset($_SESSION["rol"])) {
    header("Location: login.php");
} else if ($_SESSION["rol"] != "admin") {
    header("Location: index.php");
}

$mensaje = "";
$conecta = new PDO('mysql:host=localhost;dbname=pizzerialamiamasa', 'root', '');//conecta a la base de datos en concreto

// Obtener lista de ingredientes
$queryIngredientes = "SELECT id, nombre FROM ingredientes ORDER BY nombre";//Selecciona id y nombre de la tabla ingredientes ordenados por nombre
$consultaIngredientes = $conecta->prepare($queryIngredientes);
$consultaIngredientes->execute();
$ingredientes = $consultaIngredientes->fetchAll(PDO::FETCH_ASSOC);//Nos devuelve un array asociativo con todos los campos y sus valores
//fetch-> solo una fila fetchAll-> Todas las filas

// Si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {//indica que el formulario ha sido enviado
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen = "";
    $ingredientesSeleccionados = isset($_POST['ingredientes']) ? $_POST['ingredientes'] : []; //operador ternario, if-else simple
    /*Equivalencia del ternario:
    if (isset($_POST['ingredientes'])){
        $ingredientesSeleccionados = $_POST['ingredientes'];
    } else {
        $ingredientesSeleccionados = [];
    }
    */

    // Procesar imagenç
    //Todo lo que son ficheros se tratan con $_FILES
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) { //UPLOAD_ERR_OK gestina de manera extraña el mensaje de error
        $archivo = $_FILES['imagen'];//Cuando se sube una imagen se guarda en un espacio temporal, factible de ser eliminado
        $tipo = mime_content_type($archivo['tmp_name']);//mime_content_type nos dice el tipo de fichero que se esta manejando
        //tmp_name es el nombre temporal del fichero---equiuvalente-> $tipo = $archivo["type"];

        if ($tipo === 'image/jpeg') {
            // Generar nombre único
            $cadena = bin2hex(random_bytes(5)); //genera una cadena aleatoria de 5 caracteres aleatorios
            //equivalente --> $cadena = uniqid(); pero sin controlar el numero de caracteres
            $nombreImagen = pathinfo($archivo['name'], PATHINFO_FILENAME); //pathinfo recupera solo el nombre del fichero sin la extension
            $nombreFinal = $nombreImagen . '_' . $cadena . '.jpg';

            // Mover imagen
            move_uploaded_file($archivo['tmp_name'], 'assets/images/pizzas/' . $nombreFinal);
            $imagen = $nombreFinal;
        } else {
            $mensaje = "Solo se permite subir imágenes JPG.";
        }
    } else {
        $mensaje = "Debe seleccionar una imagen.";
    }

    // Insertar pizza si no hubo error
    if (!$mensaje) {
        $query = "INSERT INTO pizzas (nombre, descripcion, precio, imagen) VALUES (:nombre, :descripcion, :precio, :imagen)";
        $consulta = $conecta->prepare($query);
        $consulta->bindParam(':nombre', $nombre);
        $consulta->bindParam(':descripcion', $descripcion);
        $consulta->bindParam(':precio', $precio);
        $consulta->bindParam(':imagen', $imagen);
        $consulta->execute();
        //En este punto lo que falta son los ingredientes
        $idPizza = $conecta->lastInsertId();//Solo es valido si las id se generan de forma automatica
        if (!empty($ingredientesSeleccionados)) {
            $queryRel = "INSERT INTO pizza_ingrediente (id_pizza, id_ingrediente) VALUES (:id_pizza, :id_ingrediente)";
            $consultaRel = $conecta->prepare($queryRel);
            foreach ($ingredientesSeleccionados as $idIngred) {
                $consultaRel->execute([':id_pizza' => $idPizza, ':id_ingrediente' => (int)$idIngred]);
            }
        }
        $mensaje = "Pizza insertada correctamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Añadir Pizza</title>
</head>

<body>
    <?php require_once('menu.php'); ?>
    <h1>Añadir Pizza</h1>

    <?php if ($mensaje): ?>
        <p><?= $mensaje ?></p>
    <?php endif; ?>

    <?php if (!$mensaje || strpos($mensaje, '❌') !== false): ?>
        <form method="post" enctype="multipart/form-data">
            <p>Nombre: <input type="text" name="nombre" required></p>
            <p>Descripción:<br><textarea name="descripcion" rows="4" cols="40" required></textarea></p>
            <p>Precio: <input type="text" name="precio" required></p>
            <p>Ingredientes:<br>
                <?php if (!empty($ingredientes)): ?>
                    <?php foreach ($ingredientes as $ing): ?>
                        <label>
                            <input type="checkbox" name="ingredientes[]" value="<?= $ing['id'] ?>"> <?= htmlspecialchars($ing['nombre']) ?>
                            <!-- Los corchetes vacios indican que lo que devuelve es un array, para poder marcar varios (Solo en caso de checkbox con el mismo nombre)-->
                        </label><br>
                    <?php endforeach; ?>
                <?php else: ?>
                    <em>No hay ingredientes definidos.</em>
                <?php endif; ?>
            </p>
            <p>Imagen (.jpg): <input type="file" name="imagen" accept=".jpg,image/jpeg" required></p>
                <!-- accept indica que la extension del archivo aceptado es .jpg-->
            <p><input type="submit" value="Insertar pizza"></p>
        </form>
    <?php else: ?>
        <p><a href="insert-pizza.php">Añadir una pizza</a></p>
    <?php endif; ?>
</body>

</html>