<?php
session_start();

if (isset($_SESSION["usuario"])) {
    header("Location: principal.php");
    exit;
}

if (isset($_POST["login"])) {
    $usuario = $_POST["usuario"];
    $pass = $_POST["pass"];

    try {
        $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
        $bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $consulta->execute([$usuario]);

        if ($consulta->rowCount() == 1) {
            $usuarioDatos = $consulta->fetch(PDO::FETCH_ASSOC);

            if (password_verify($pass, $usuarioDatos["pass"])) {
                $_SESSION["usuario"] = $usuarioDatos["usuario"];
                $_SESSION["rol"] = $usuarioDatos["rol"]; // Guardamos el rol
                header("Location: principal.php");
                exit();
            } else {
                $error = "Usuario o contraseña incorrecta";
            }
        } else {
            $error = "Usuario o contraseña incorrecta";
        }

    } catch (PDOException $e) {
        $error = "Error en la conexión: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Iniciar Sesión - Padel Wear Shop</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/login.css" />
</head>

<body>
    <!-- CABECERA -->
    <div class="cabecera1">

        <div class="iconoMenu" id="iconoMenu">&#9776;</div>

        <div class="contenedormenu">
            <ul class="menu">
                <li><a href="productos.php">Productos</a></li>
                <li><a href="pedidos.php">Pedidos</a></li>
                <?php
                if (isset($_SESSION["rol"]) && $_SESSION["rol"] === "admin") {
                    echo '<li><a href="admin.php">Panel Administrador</a></li>';
                }
                ?>
            </ul>
        </div>

        <div class="logo">
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="Padel Wear Shop Logo" /></a>
        </div>

        <?php
        if (isset($_SESSION["usuario"])) {
            $usuarioSesion = $_SESSION["usuario"];
            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $usuarioSesion</h5></div></div>";
            echo "<div class='contenedorLogin'><div class='login'><a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a></div></div>";
        } else {
            echo "<div class='contenedorLogin'><div class='login'><a href='login.php'>Login</a></div></div>";
        }
        ?>

        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if (isset($_SESSION["carrito"]) && count($_SESSION["carrito"]) > 0) echo "<span class='contadorCarrito'>".count($_SESSION["carrito"])."</span>"; ?>
                </a>
            </div>
        </div>
    </div>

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

    <!-- FORMULARIO ORIGINAL, SIN EDITAR -->
    <div class="contenidoPagina">
        <div class="cajaPagina">
            <form method="POST">
                <div class="Principal">
                    <div class="contenedorprincipal">
                        <h1>Iniciar Sesión</h1>
                        Usuario: <input type="text" name="usuario" placeholder="Introduce tu usuario">
                        <br><br>
                        Contraseña: <input type="password" name="pass" placeholder="Introduce tu contraseña">
                        <?php
                        if (isset($error)) {
                            echo "<br><br><p style='color: red; text-align: center;'>$error</p>";
                        }
                        ?>
                        <br><br>
                        <input class="botonConfirmar" type="submit" name="login" value="Iniciar sesión">
                    </div>
                </div>
            </form>
            <p style="text-align:center; margin-top:10px;">¿Aún no tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>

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
                    <h3>Contáctenos</h3>
                    <ul>
                        <li><p>Si tienes alguna duda contacta a :</p></li>
                        <li><p>padelwearshop@gmail.com</p></li>
                        <li><p>645852359</p></li>
                    </ul>
                </div>
                <div class="linksFooter">
                    <h3>Síguenos</h3>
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

</body>
</html>
