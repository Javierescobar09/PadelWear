<?php
session_start();

?>

<!DOCTYPE html>
<html lang="es">



<head>
    <meta charset="UTF-8">
    <title>Política de Devolución | Padel Wearshop</title>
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
            <h4>POLÍTICA DE DEVOLUCIÓN DE PADEL WEARSHOP</h4>
            <br>
            En PADEL WEARSHOP, queremos que estés satisfecho con tu compra. Si por alguna razón no estás completamente
            contento con tu pedido, ofrecemos una política de devolución clara y sencilla. Esta política aplica
            únicamente a las compras realizadas en nuestro sitio web oficial.
            <br><br>

            <h4>PLAZO PARA REALIZAR UNA DEVOLUCIÓN</h4>
            <br>
            Dispones de un plazo de 14 días naturales desde la fecha de recepción del pedido para solicitar la
            devolución de uno o más productos. El producto debe estar sin usar, en perfectas condiciones y en su
            embalaje original.
            <br><br>

            <h4>CONDICIONES PARA LA DEVOLUCIÓN</h4>
            <br>
            Para que una devolución sea aceptada, deben cumplirse las siguientes condiciones:
            <ul>
                <li>El producto no debe haber sido utilizado ni lavado.</li>
                <li>Debe incluir todas las etiquetas y embalajes originales.</li>
                <li>No debe presentar manchas, olores, daños ni signos de uso.</li>
                <li>Debe acompañarse del comprobante de compra.</li>
            </ul>
            <br>

            <h4>PRODUCTOS QUE NO ADMITEN DEVOLUCIÓN</h4>
            <br>
            Por motivos de higiene, no se aceptan devoluciones de ropa interior, calcetines u otros productos similares
            si han sido desprecintados.
            <br><br>

            <h4>PROCESO DE DEVOLUCIÓN</h4>
            <br>
            1. Escribe un correo a <b>padelwearshop@gmail.com</b> indicando tu número de pedido, el producto que deseas
            devolver y el motivo.<br>
            2. Una vez aprobada tu solicitud, recibirás instrucciones detalladas sobre cómo realizar el envío.<br>
            3. Los costes de envío por devolución corren a cargo del cliente, salvo que el producto haya llegado
            defectuoso o equivocado.<br>
            4. Tras recibir y verificar el producto, procederemos a realizar el reembolso correspondiente en un plazo
            máximo de 7 días hábiles.
            <br><br>

            <h4>CAMBIOS DE PRODUCTO</h4>
            <br>
            Actualmente no gestionamos cambios directos. Si deseas cambiar un producto, deberás solicitar una devolución
            y realizar una nueva compra.
            <br><br>

            <h4>REEMBOLSOS</h4>
            <br>
            El reembolso se realizará utilizando el mismo método de pago empleado en la compra original. Te enviaremos
            un correo de confirmación una vez procesado.
            <br><br>

            <h4>PRODUCTOS DEFECTUOSOS O ERRÓNEOS</h4>
            <br>
            Si recibes un producto dañado o que no corresponde con tu pedido, por favor contáctanos de inmediato. En
            estos casos, asumiremos los gastos de devolución y reposición.
            <br><br>

            <h4>CONTACTO</h4>
            <br>
            Para cualquier duda relacionada con devoluciones, puedes ponerte en contacto con nosotros:
            <br><br>
            Correo electrónico: <b>padelwearshop@gmail.com</b><br>
            Dirección: Calle Estrella 17, Fuentes de Andalucía, SE, 41420, España


</body></html>