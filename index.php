<?php

session_start();

require_once("./bbdd.php");

$message = "";

try {
    $conecta = new PDO($cadena_conexion, $usuario, $clave);
    $query = "SELECT id, nombre, precio, imagen FROM pizzas";
    $consulta = $conecta->prepare($query);
    $consulta->execute();
    $pizzas = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Se ha producido un error. Inténtelo más tarde.";
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzeria La mía masa!</title>
    <style>
        img {
            width: 150px;
        }
    </style>
</head>

<body>
    <?php require_once('./menu.php'); ?>

    <h1>Lista de Pizzas</h1>
    <?php if ($message=="") { ?>
    <table border="1" cellpadding="10" cellspacing="10">
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio</th>
        </tr>
        <?php foreach ($pizzas as $pizza): ?>
            <tr>
                <td><img src="./assets/images/pizzas/<?= htmlspecialchars($pizza['imagen']) ?>" alt="<?= htmlspecialchars($pizza['nombre']) ?>"></td>
                <td><a href="./pizza.php?id=<?= $pizza['id'] ?>"><?= htmlspecialchars($pizza['nombre']) ?></a></td>
                <td><?= $pizza['precio'] ?> €</td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php } else { ?>
        <p><?= $message ?></p>
    <?php } ?>
</body>

</html>