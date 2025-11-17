<?php
session_start();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Terminos y Condiciones | Padel Wearshop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Estilos y fuentes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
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

        <div class="iconoMenu" id="iconoMenu">
            &#9776;
        </div>

        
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

        <div class="logo">
            <a href="../principal.php"><img src="../img/padel_wearshop.png" alt="Logo Padel Wearshop"></a>
        </div>

        <?php
        if (isset($_SESSION["usuario"])) {
            $usuario = $_SESSION["usuario"];

            $bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");
            $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $consulta->execute([$usuario]);

            $usuario = $consulta->fetch();
            $nombreReal = $usuario["usuario"];

            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $nombreReal</h5></div></div>";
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
                    $cantidad = isset($_SESSION["carrito"]) ? count($_SESSION["carrito"]) : 0;
                    if ($cantidad > 0) {
                        echo "<span class='contadorCarrito'>$cantidad</span>";
                    }
                    ?>
                </a>
            </div>
        </div>
    </div>

    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuHamburguesa">
            <li><a href="../productos.php">Productos</a></li>
            <li><a href="../pedidos.php">Pedidos</a></li>
            <li><a href="../carrito.php">Carrito</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>
    <br>
    <div class="contprivacidad">
        <div class="privacidad">
            <p>
            <h4>TÉRMINOS Y CONDICIONES DE USO – PADEL WEARSHOP</h4>
            <br>
            Bienvenido al sitio web de PADEL WEARSHOP. Al acceder y utilizar este sitio web, aceptas los presentes
            Términos y Condiciones. Te rogamos que los leas detenidamente antes de realizar cualquier pedido. Si no
            estás de acuerdo con alguno de estos términos, por favor, no utilices nuestro sitio.
            <br><br>

            <h4>IDENTIFICACIÓN</h4>
            <br>
            Este sitio web es propiedad de PADEL WEARSHOP con domicilio en Calle Estrella 17, Fuentes de Andalucía, SE,
            41420, España. Puedes contactarnos a través del correo electrónico <b>padelwearshop@gmail.com</b>.
            <br><br>

            <h4>CONDICIONES DE USO</h4>
            <br>
            Al utilizar este sitio, te comprometes a:
            <ul>
                <li>Utilizarlo únicamente con fines legales y no realizar ninguna actividad fraudulenta.</li>
                <li>Proporcionar información veraz al registrarte o realizar un pedido.</li>
                <li>No realizar ningún intento de dañar el sitio ni utilizarlo con fines maliciosos.</li>
            </ul>
            <br>

            <h4>PROPIEDAD INTELECTUAL</h4>
            <br>
            Todo el contenido de este sitio web, incluyendo textos, imágenes, logotipos, gráficos, diseño y software,
            está protegido por derechos de autor y propiedad intelectual. Queda prohibida su reproducción total o
            parcial sin autorización expresa de PADEL WEARSHOP.
            <br><br>

            <h4>PRECIO Y DISPONIBILIDAD</h4>
            <br>
            Todos los precios están en euros e incluyen el IVA correspondiente. Los productos están sujetos a
            disponibilidad. En caso de que un producto no esté disponible tras realizar tu pedido, te informaremos lo
            antes posible y procederemos al reembolso si ya has realizado el pago.
            <br><br>

            <h4>PROCESO DE COMPRA</h4>
            <br>
            Para realizar una compra deberás seguir el proceso de compra online y hacer clic en "Finalizar pedido". Al
            hacerlo, estás realizando una oferta vinculante para comprar los productos seleccionados. Una vez recibamos
            tu pedido, te enviaremos una confirmación por correo electrónico.
            <br><br>

            <h4>ENVÍOS</h4>
            <br>
            Los pedidos se procesan en un plazo de 1 a 3 días laborables. Los plazos de entrega varían según la zona
            geográfica y se especifican durante el proceso de compra. PADEL WEARSHOP no se responsabiliza de los
            retrasos ocasionados por causas ajenas como incidencias logísticas o festivos locales.
            <br><br>

            <h4>DEVOLUCIONES</h4>
            <br>
            Puedes consultar nuestra política completa de devoluciones en la sección "Política de Devolución". Aceptamos
            devoluciones en un plazo de 14 días naturales desde la recepción del pedido, sujeto a las condiciones
            descritas allí.
            <br><br>

            <h4>LIMITACIÓN DE RESPONSABILIDAD</h4>
            <br>
            PADEL WEARSHOP no se hace responsable de los daños derivados del uso del sitio web o de los productos
            adquiridos, salvo que dichos daños sean causados directamente por nuestra negligencia.
            <br><br>

            <h4>MODIFICACIONES</h4>
            <br>
            Nos reservamos el derecho a modificar estos Términos y Condiciones en cualquier momento. Los cambios
            entrarán en vigor en el momento de su publicación en el sitio web. Es tu responsabilidad revisar estos
            términos periódicamente.
            <br><br>

            <h4>LEY APLICABLE Y JURISDICCIÓN</h4>
            <br>
            Estas condiciones se rigen por la legislación española. Para cualquier conflicto derivado del uso del sitio
            o de las compras realizadas, ambas partes se someten a los Juzgados y Tribunales de Sevilla, renunciando
            expresamente a cualquier otro fuero que pudiera corresponderles.
            <br><br>

            <h4>CONTACTO</h4>
            <br>
            Para cualquier duda sobre estos Términos y Condiciones, puedes ponerte en contacto con nosotros:<br><br>
            Correo electrónico: <b>padelwearshop@gmail.com</b><br>
            Dirección postal: Calle Estrella 17, Fuentes de Andalucía, SE, 41420, España

</body></html>