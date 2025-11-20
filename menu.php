    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <?php if (isset($_SESSION["rol"])) { ?>
            <li><a href="logout.php">Logout</a></li>
            <?php } else { ?>
            <li><a href="login.php">Login</a></li>
            <?php } ?>
            <?php if (isset($_SESSION["rol"]) && $_SESSION["rol"] == "admin") { ?>
            <li><a href="admin-pizzas.php">Administrar pizzas</a></li>
            <?php } ?>
        </ul>
    </nav>