<?php

session_start();

require_once("./bbdd.php");

$message = "";

try {
    $conecta = new PDO($cadena_conexion, $usuario, $clave);
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    $query = "SELECT nombre, descripcion, precio, imagen FROM pizzas WHERE id = :id";
    $consulta = $conecta->prepare($query);
    $consulta->execute([':id' => $id]);
    $pizza = $consulta->fetch(PDO::FETCH_ASSOC);
    if ($consulta->rowCount() > 0) {

        $nombre = htmlspecialchars($pizza["nombre"]);
        $descripcion = htmlspecialchars($pizza["descripcion"]);
        $precio = htmlspecialchars($pizza["precio"]);
        $imagen = htmlspecialchars($pizza["imagen"]);

        $queryIngredientes = "
            SELECT ingredientes.nombre 
            FROM ingredientes 
            INNER JOIN pizza_ingrediente ON ingredientes.id = pizza_ingrediente.id_ingrediente 
            WHERE pizza_ingrediente.id_pizza = :id";
        $consultaIngredientes = $conecta->prepare($queryIngredientes);
        $consultaIngredientes->execute([':id' => $id]);
        $ingredientes = $consultaIngredientes->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (PDOException $e) {
    $message = "Se ha producido un error. Inténtelo más tarde.";
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzería La mia masa! - Pizza <?= $nombre; ?></title>
    <style>
        img {
            width: 150px;
        }
    </style>
</head>

<body>
    <?php require_once('menu.php'); ?>

    <?php if ($message == "") { ?>
        <?php if ($pizza): ?>
            <h1><?= $nombre; ?></h1>
            <p><strong>Descripción:</strong> <?= nl2br($descripcion) ?></p>
            <p><strong>Precio:</strong> <?= $precio; ?> €</p>
            <img src="images/pizzas/<?= $imagen; ?>" alt="<?= $nombre; ?>">
            <h2>Ingredientes:</h2>
            <ul>
                <?php foreach ($ingredientes as $ingrediente): ?>
                    <li><?= htmlspecialchars($ingrediente) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Pizza no encontrada.</p>
        <?php endif; ?>
    <?php } else { ?>
        <p><?= $message ?></p>
    <?php } ?>
</body>

</html>