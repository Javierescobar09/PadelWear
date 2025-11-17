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
    <title>Pedidos</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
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

    <div class="cajacontpedidos">
        <div class="contenidoPedidos">
            <h1>Mis Pedidos</h1>

            <?php
            if (isset($_SESSION["usuario"])) {
                try {
                    $bd = new PDO('mysql:host=localhost;dbname=padelwear;charset=utf8', "root", "", [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                    ]);
                    $usuario = $_SESSION['usuario'];
                    $consulta = $bd->prepare("SELECT pedidos.id, pedidos.fecha_pedido, pedidos.estado, productos.nombre, productos.precio 
                                FROM pedidos 
                                INNER JOIN productos ON pedidos.id_producto = productos.id 
                                WHERE pedidos.id_usuario = (SELECT id FROM usuarios WHERE usuario = ?)");
                    $consulta->execute([$usuario]);
                    $pedidos = $consulta->fetchAll();

                    if ($pedidos) {
                        echo "<div class='tabla-responsive'><table border='1'>";
                        echo "<tr><th>ID Pedido</th><th>Fecha</th><th>Estado</th><th>Producto</th><th>Precio</th></tr>";
                        foreach ($pedidos as $pedido) {
                            echo "<tr>";
                            echo "<td>" . $pedido['id'] . "</td>";
                            echo "<td>" . $pedido['fecha_pedido'] . "</td>";
                            echo "<td>" . $pedido['estado'] . "</td>";
                            echo "<td>" . $pedido['nombre'] . "</td>";
                            echo "<td>" . number_format($pedido['precio'], 2, ',', '.') . "€</td>";
                            echo "</tr>";
                        }
                        echo "</table></div>";
                    } else {
                        echo "<p>No tienes pedidos registrados.</p>";
                    }
                } catch (PDOException $e) {
                    echo "<p>Error en la base de datos: " . $e->getMessage() . "</p>";
                }
            } else {
                echo "<div class='centradoLinks'>";
                echo "Debes iniciar sesión para poder ver tus pedidos<br>";
                echo "<a href='login.php'>Iniciar Sesión</a><br><br>";
                echo "<a href='productos.php'>Volver a la web</a>";
                echo "</div>";
            }
            ?>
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
                    <h3>Contactenos</h3>
                    <ul>
                        <li>
                            <p>Si tienes alguna duda contacta a :</p>
                        </li>
                        <br>
                        <li>
                            <p>padelwearshop@gmail.com</p>
                        </li>
                        <br>
                        <li>
                            <p>645852359</p>
                        </li>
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

    <!-- Script menú responsive -->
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
