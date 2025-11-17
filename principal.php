<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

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
    <title>Padel Wearshop</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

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
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="Logo Padel Wearshop"></a>
        </div>

        <?php
        if (isset($_SESSION["usuario"])) {
            $usuario = $_SESSION["usuario"];

            $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
            $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $consulta->execute([$usuario]);
            $usuarioDatos = $consulta->fetch();
            $nombreReal = $usuarioDatos["usuario"];
            $rol = $usuarioDatos["rol"];

            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $nombreReal</h5></div></div>";

            // Mostrar Panel Administrador solo si es admin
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
        <ul class="menuProducto">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <?php
            // Menú responsive: mostrar Panel Admin solo si es admin
            if (isset($rol) && $rol === "admin") {
                echo '<li><a href="admin.php">Panel Administrador</a></li>';
            }
            ?>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="contenidoPagina">
        <div class="cajaPagina">
            <!-- Carrusel / Imagen principal -->
            <div class="cajacarrusel">
                <img src="img/portada.jpeg" alt="Imagen principal">
                <a href="productos.php" class="botonCarrusel">Ver Productos</a>
            </div>

            <!-- Productos más vendidos -->
            <div class="sugerencias">
                <h1>Productos Más Vendidos</h1>
                <div class="productos">
                    <?php
                    $productos = [];
                    try {
                        $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
                        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        $consulta = $bd->prepare("
                            SELECT p.id, p.nombre, p.precio, p.imagen
                            FROM productos p
                            JOIN pedidos pe ON p.id = pe.id_producto
                            GROUP BY p.id
                            ORDER BY COUNT(pe.id_producto) DESC
                            LIMIT 5
                        ");
                        $consulta->execute();
                        $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
                    } catch (PDOException $e) {
                        echo "Error en la conexión: " . $e->getMessage();
                    }

                    foreach ($productos as $producto) {
                        echo '<a href="productos/producto' . $producto['id'] . '.php" class="producto">';
                        echo '<img src="img/' . $producto['imagen'] . '" alt="' . $producto['nombre'] . '">';
                        echo '<div class="info">';
                        echo '<h2>' . $producto['nombre'] . '</h2>';
                        echo '<p>' . number_format($producto['precio'], 2, ',', '.') . '€</p>';
                        echo '</div>';
                        echo '</a>';
                    }
                    ?>
                </div>
                <a href="productos.php" class="exploraMas">EXPLORA MÁS</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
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
                    <h3>Contáctenos</h3>
                    <ul>
                        <li><p>Si tienes alguna duda contacta a:</p></li>
                        <br>
                        <li><p>padelwearshop@gmail.com</p></li>
                        <br>
                        <li><p>645852359</p></li>
                    </ul>
                </div>

                <div class="linksFooter">
                    <h3>Síguenos</h3>
                    <div class="linkSocial">
                        <a href=""><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/padel_wearshop?igsh=MTlzemo3OWJtZjN3ZQ=="><i
                                class="fab fa-instagram"></i></a>
                        <a href=""><i class="fab fa-tiktok"></i></a>
                        <a href=""><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
