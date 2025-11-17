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
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>
    <!-- CABECERA -->
    <div class="cabecera1">

        <!-- Icono hamburguesa visible solo en móvil -->
        <div class="iconoMenu" id="iconoMenu">&#9776;</div>

        <!-- Menú en vista de escritorio -->
        <div class="contenedormenu">
            <ul class="menu">
                <li><a href="productos.php">Productos</a></li>
                <li><a href="pedidos.php">Pedidos</a></li>
            </ul>
        </div>

        <!-- Logo centrado -->
        <div class="logo">
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="Logo Padel Wearshop"></a>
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

            // Mostrar enlace al Panel Admin si es administrador
            if ($rol === "admin") {
                echo "<div class='contenedorLogin'><div class='login'><a href='admin.php'>Panel Administrador</a></div></div>";
            }

            echo "<div class='contenedorLogin'><div class='login'><a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a></div></div>";
        } else {
            echo "<div class='contenedorLogin'><div class='login'><a href='login.php'>Login</a></div></div>";
        }
        ?>

        <!-- Cesta -->
        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php
                    $cantidad = count($_SESSION["carrito"]);
                    if ($cantidad > 0) {
                        echo "<span class='contadorCarrito'>$cantidad</span>";
                    }
                    ?>
                </a>
            </div>
        </div>
    </div>

    <!-- Menú responsive hamburguesa -->
    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuHamburguesa">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
            <?php if (isset($rol) && $rol === "admin") echo '<li><a href="admin.php">Panel Administrador</a></li>'; ?>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO -->
    <section class="contenidoPagina">
        <div class="cajaPajina">
            <?php
            try {
                $bd = new PDO("mysql:host=localhost;dbname=padelwear;charset=utf8", "root", "");
                $consulta = $bd->prepare("SELECT id, nombre, precio, imagen FROM productos");
                $consulta->execute();
                $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                echo "Error en la conexión: " . $e->getMessage();
            }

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
            ?>
        </div>
    </section>

    <!-- FOOTER -->
    <div class="footer">
        <div class="contenedorFooter">
            <div class="filaFooter">
                <div class="linksFooter">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="enlacesRapidos/PoliticasPrivacidad.php">Políticas de Privacidad</a></li>
                        <li><a href="enlacesRapidos/PoliticasDevolucion.php">Políticas de Devolución</a></li>
                        <li><a href="enlacesRapidos/TerminosCondiciones.php">Términos y Condiciones</a></li>
                    </ul>
                </div>
                <div class="linksFooter">
                    <h3>Contactenos</h3>
                    <ul>
                        <li><p>Si tienes alguna duda contacta a :</p></li>
                        <li><p>padelwearshop@gmail.com</p></li>
                        <li><p>645852359</p></li>
                    </ul>
                </div>
                <div class="linksFooter">
                    <h3>Siguenos</h3>
                    <div class="linkSocial">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT MENU HAMBURGUESA -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const iconoMenu = document.getElementById("iconoMenu");
            const menuResponsive = document.getElementById("menuResponsive");
            if (iconoMenu && menuResponsive) {
                iconoMenu.addEventListener("click", function () {
                    menuResponsive.classList.toggle("activo");
                });
            }
        });
    </script>
</body>

</html>
