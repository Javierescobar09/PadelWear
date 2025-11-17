<?php
session_start();

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if (isset($_GET["idProducto"])) {
    $idProducto = $_GET["idProducto"];

    if (!in_array($idProducto, $_SESSION["carrito"])) {
        $_SESSION["carrito"][] = $idProducto;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producto 2</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Obtener elementos
        const iconoMenu = document.getElementById("iconoMenu");
        const menuResponsive = document.getElementById("menuResponsive");

        // Asegurarse de que los elementos existen
        if (iconoMenu && menuResponsive) {
            // Añadir el evento 'click' al icono de la hamburguesa
            iconoMenu.addEventListener("click", function() {
                // Alternar la clase 'activo' en el menú responsive
                menuResponsive.classList.toggle("activo");
            });
        }
    });
</script>


<body>
        <div class="cabecera1">

    <!-- Icono hamburguesa visible solo en móvil -->
    <div class="iconoMenu" id="iconoMenu">
        &#9776;
    </div>

    <!-- Menú en vista de escritorio -->
    <div class="contenedormenu">
        <ul class="menu">
            <li><a href="../productos.php">Productos</a></li>
        </ul>
    </div>

    <div class="contenedormenu">
        <ul class="menu">
            <li><a href="../pedidos.php">Pedidos</a></li>
        </ul>
    </div>

    <!-- Logo centrado -->
    <div class="logo">
        <a href="../principal.php"><img src="../img/padel_wearshop.png" alt="img"></a>
    </div>

    <?php
    if (isset($_SESSION["usuario"])) {
        $usuario = $_SESSION["usuario"];

        $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
        $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $consulta->execute([$usuario]);

        $usuario = $consulta->fetch();
        $nombreReal = $usuario["usuario"];

        echo "<div class='contenedorLogin'>";
        echo "<div class='login'>";
        echo "<h5>Hola, $nombreReal</h5>";
        echo "</div>";
        echo "</div>";

        echo "<div class='contenedorLogin'>";
        echo "<div class='login'>";
        echo "<a href='../logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a>";
        echo "</div>";
        echo "</div>";
    } else {
        echo "<div class='contenedorLogin'>";
        echo "<div class='login'>";
        echo '<a href="../login.php">Login</a>';
        echo '</div>';
        echo '</div>';
    }
    ?>

    <div class="contenedorCesta">
    <div class="cesta">
        <a href="../carrito.php">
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

<!-- Menú desplegable hamburguesa para móviles -->
<nav class="menuResponsive" id="menuResponsive">
    <ul class="menuHamburguesa">
        <li><a href="../productos.php">Productos</a></li>
        <li><a href="../pedidos.php">Pedidos</a></li>
        <li><a href="../carrito.php">Carrito</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</nav>

    <section class="contenidoPagina">
        <div class="productoDentro">
            <div class="producto-imagen">
                <img src="../img/camisetaBull1.jpg" alt="">
            </div>

            <?php
            $bd = new PDO("mysql:host=localhost;dbname=padelwear;charset=utf8", "root", "");

            $resultado = $bd->prepare("SELECT * FROM productos WHERE id = ?");
            $resultado->execute([6]);

            $registro = $resultado->fetch();

            if ($registro) {
                echo '<div class="producto-info">';
                echo '<h1>' . $registro['nombre'] . '</h1>';
                echo '<p class="precio">Precio: ' . number_format($registro['precio'], 2, ',', '.') . '€</p>';

                echo '<ul>';
                foreach ($registro as $campo => $valor) {
                    if ($campo === 'descripcion') {
                        echo '<p class="descripcion">' . $valor . '</p>';
                    }
                }
                echo '</ul>';

                echo '<div class="contDownloader">';
                echo '<a href="?idProducto=' . $registro['id'] . '">';
                echo '<h3>Añadir al carrito</h3>';
                echo '<i class="fa-solid fa-cart-shopping"></i>';
                echo '</a>';
                echo '</div>';

                echo '</div>';
            }
            ?>
        </div>
    </section>

    <br><br>

    <div class="footer">
        <div class="contenedorFooter">
            <div class="filaFooter">
                <div class="linksFooter">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="../enlacesRapidos/PoliticasPrivacidad.php">Políticas de Privacidad</a></li>
                        <li><a href="../enlacesRapidos/PoliticasDevolucion.php">Políticas de Devolución</a></li>
                        <li><a href="../enlacesRapidos/TerminosCondiciones.php">Términos y Condiciones</a></li>
                    </ul>
                </div>
                <div class="linksFooter">
                    <h3>Contáctenos</h3>
                    <ul>
                        <li>
                            <p>Si tienes alguna duda contacta a :</p>
                        </li><br>
                        <li>
                            <p>padelwearshop@gmail.com</p>
                        </li><br>
                        <li>
                            <p>645852359</p>
                        </li>
                    </ul>
                </div>
                <div class="linksFooter">
                    <h3>Síguenos</h3>
                    <div class="linkSocial">
                        <a href=""><i class="fab fa-facebook-f"></i></a>
                        <a href=""><i class="fab fa-instagram"></i></a>
                        <a href=""><i class="fab fa-tiktok"></i></a>
                        <a href=""><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>