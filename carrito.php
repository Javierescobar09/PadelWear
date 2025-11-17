<?php
session_start();

if (isset($_POST["borrarTodo"])) {
    $_SESSION["carrito"] = [];
}

if (isset($_POST["borrar"])) {
    $idProductoBorrar = $_POST["idProductoBorrar"];
    $indiceElementoABorrar = array_search($idProductoBorrar, $_SESSION["carrito"]);
    unset($_SESSION["carrito"][$indiceElementoABorrar]);
}

if (isset($_POST["comprar"])) {
    if (!isset($_SESSION["usuario"])) {
        echo "<script>
            alert('Debes iniciar sesión para realizar la compra.');
            window.location.href = 'login.php';
        </script>";
        exit;
    }

    if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) {

        $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

        $usuario = $_SESSION["usuario"];
        $consulta = $bd->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $consulta->execute([$usuario]);
        $usuario = $consulta->fetch();
        $usuario_id = $usuario["id"];

        foreach ($_SESSION["carrito"] as $refProducto) {
            try {
                $consultaProducto = $bd->prepare("SELECT * FROM productos WHERE id = ?");
                $consultaProducto->execute([$refProducto]);
                $producto = $consultaProducto->fetch();

                // Insertar pedido (cantidad 1 por defecto)
                $consultaPedido = $bd->prepare("INSERT INTO pedidos (id_usuario, id_producto, cantidad) VALUES (?, ?, 1)");
                $consultaPedido->execute([$usuario_id, $refProducto]);

            } catch (PDOException $e) {
                echo "<script>
            alert('Error en la base de datos: " . addslashes($e->getMessage()) . "');
            window.location.href = 'carrito.php';
        </script>";
                exit;
            }
        }

        $_SESSION["carrito"] = [];
        echo "<script>alert('Compra realizada con éxito');</script>";
    } else {
        echo "<script>alert('Tu carrito está vacío');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Obtener elementos
        const iconoMenu = document.getElementById("iconoMenu");
        const menuResponsive = document.getElementById("menuResponsive");

        // Asegurarse de que los elementos existen
        if (iconoMenu && menuResponsive) {
            // Añadir el evento 'click' al icono de la hamburguesa
            iconoMenu.addEventListener("click", function () {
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
                <li><a href="productos.php">Productos</a></li>
            </ul>
        </div>

        <div class="contenedormenu">
            <ul class="menu">
                <li><a href="pedidos.php">Pedidos</a></li>
            </ul>
        </div>
        <!-- Logo centrado -->
        <div class="logo">
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="img"></a>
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
            echo "<a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a>";
            echo "</div>";
            echo "</div>";
        } else {
            echo "<div class='contenedorLogin'>";
            echo "<div class='login'>";
            echo '<a href="login.php">Login</a>';
            echo '</div>';
            echo '</div>';
        }
        ?>

        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Menú desplegable hamburguesa para móviles -->
    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuHamburguesa">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
    <div class="cajacontCarrito">
        <div class="contenidoCarrito">
            <h1>Carrito de Compras</h1>

            <?php
            $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

            if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) {
                echo "<table border='1'>";
                echo "<tr><th>Nombre Producto</th><th>Precio</th><th>Borrar</th></tr>";

                foreach ($_SESSION["carrito"] as $idProducto) {
                    $consulta = $bd->prepare("SELECT * FROM productos WHERE id = ?");
                    $consulta->execute([$idProducto]);

                    $producto = $consulta->fetch();

                    $nombreProducto = $producto["nombre"];
                    $precioProducto = $producto["precio"];

                    echo "<tr>";
                    echo "<td>$nombreProducto</td>";
                    echo "<td>$precioProducto</td>";
                    echo "<form method='post'>";
                    echo "<input type='hidden' value='$idProducto' name='idProductoBorrar'>";
                    echo "<td><input type='submit' value='Borrar producto' name='borrar'></td>";
                    echo "</form>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Tu carrito está vacío.</p>";
            }
            ?>

            <br>

            <form method="post">
                <input type="submit" value="Comprar" name="comprar">
            </form>

            <form method="post">
                <input type="submit" value="Borrar todo" name="borrarTodo">
            </form>

            <a href="productos.php">Seguir comprando</a>
        </div>
    </div>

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
                        <li>
                            <p>Si tienes alguna duda, contacta a:</p>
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
                        <a href="https://www.instagram.com/_yo3d_/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/_yo3d_/"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.instagram.com/_yo3d_/"><i class="fab fa-tiktok"></i></a>
                        <a href="https://www.instagram.com/_yo3d_/"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>