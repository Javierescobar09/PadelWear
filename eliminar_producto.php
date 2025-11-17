<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>

    <div class="cabecera1">

        <div class="iconoMenu" id="iconoMenu">&#9776;</div>

        <div class="contenedormenu">
            <ul class="menu">
                <li><a href="productos.php">Productos</a></li>
                <li><a href="pedidos.php">Pedidos</a></li>
            </ul>
        </div>

        <div class="logo">
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="img"></a>
        </div>

        <?php
        if (isset($_SESSION["usuario"])) {
            $usuario = $_SESSION["usuario"];
            $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
            $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $consulta->execute([$usuario]);
            $usuarioDB = $consulta->fetch();
            $nombreReal = $usuarioDB["usuario"];
            $rol = $usuarioDB["rol"];

            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $nombreReal</h5></div></div>";

            if ($rol === "admin") {
                echo "<div class='contenedorLogin'><div class='login'><a href='admin.php'>Panel Administrador</a></div></div>";
            }

            echo "<div class='contenedorLogin'><div class='login'><a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a></div></div>";
        } else {
            echo "<div class='contenedorLogin'><div class='login'><a href='login.php'>Login</a></div></div>";
        }
        ?>

        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php
                    $cantidad = count($_SESSION["carrito"]);
                    if ($cantidad > 0) echo "<span class='contadorCarrito'>$cantidad</span>";
                    ?>
                </a>
            </div>
        </div>
    </div>

    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuHamburguesa">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <section class="contenidoPagina">
        <div class="cajaPajina">
            <?php
            try {
                $bd = new PDO("mysql:host=localhost;dbname=padelwear;charset=utf8", "root", "");
                $consulta = $bd->prepare("SELECT id, nombre, precio, imagen FROM productos");
                $consulta->execute();
                $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

                foreach ($productos as $producto) {
                    echo '<div class="modelos">';
                    echo '<a href="productos/producto' . $producto['id'] . '.php">';
                    echo '<img src="img/' . $producto['imagen'] . '" alt="' . $producto['nombre'] . '">';
                    echo '<div class="contTitulo">';
                    echo '<h4>' . $producto['nombre'] . '</h4>';
                    echo '<h5>' . number_format($producto['precio'], 2, ',', '.') . '€</h5>';
                    echo '</div>';
                    echo '</a>';
                    echo '</div>';
                }
            } catch (PDOException $e) {
                echo "Error en la conexión: " . $e->getMessage();
            }
            ?>
        </div>
    </section>

    <div class="footer">
        <!-- Footer igual que antes -->
    </div>

    <script>
        const iconoMenu = document.getElementById("iconoMenu");
        const menuResponsive = document.getElementById("menuResponsive");
        if (iconoMenu && menuResponsive) {
            iconoMenu.addEventListener("click", () => {
                menuResponsive.classList.toggle("activo");
            });
        }
    </script>

</body>
</html>
