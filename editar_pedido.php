<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] !== "admin") {
    echo "<script>alert('Acceso denegado.'); window.location='principal.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = (int)$_GET['id'];
$bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

// Obtener datos del pedido
$stmt = $bd->prepare("
    SELECT pedidos.id, usuarios.usuario, productos.nombre, pedidos.cantidad, pedidos.estado
    FROM pedidos
    INNER JOIN usuarios ON pedidos.id_usuario = usuarios.id
    INNER JOIN productos ON pedidos.id_producto = productos.id
    WHERE pedidos.id = ?
");
$stmt->execute([$id]);
$pedido = $stmt->fetch();

if (!$pedido) {
    echo "<script>alert('Pedido no encontrado.'); window.location='admin.php';</script>";
    exit;
}

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $estado = $_POST['estado'];
    $stmt = $bd->prepare("UPDATE pedidos SET estado=? WHERE id=?");
    $stmt->execute([$estado, $id]);

    echo "<script>alert('Estado del pedido actualizado.'); window.location='admin.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pedido - Padel Wearshop</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        h1 { text-align: center; margin: 30px 0; color: #333; }
        form { max-width: 500px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        label { display: block; margin-top: 10px; font-weight: 500; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
        button { margin-top: 15px; padding: 10px 15px; background-color: #27ae60; color: #fff; border: none; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #1e874b; }
        a.volverBtn { display: block; width: 150px; margin: 20px auto; text-align: center; padding: 10px 0; background-color: #2980b9; color: #fff; text-decoration: none; border-radius: 8px; transition: 0.3s; }
        a.volverBtn:hover { background-color: #1c5d8b; }
    </style>
</head>
<body>
    <!-- CABECERA -->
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
            $rol = $_SESSION["rol"];

            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $usuario</h5></div></div>";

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
                    <?php $cantidad = count($_SESSION["carrito"]); if ($cantidad > 0) echo "<span class='contadorCarrito'>$cantidad</span>"; ?>
                </a>
            </div>
        </div>
    </div>

    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuProducto">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <?php if (isset($rol) && $rol === "admin") echo '<li><a href="admin.php">Panel Administrador</a></li>'; ?>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO -->
    <h1>Editar Pedido</h1>

    <form method="POST">
        <label>Usuario:</label>
        <input type="text" value="<?= htmlspecialchars($pedido['usuario']) ?>" disabled>

        <label>Producto:</label>
        <input type="text" value="<?= htmlspecialchars($pedido['nombre']) ?>" disabled>

        <label>Cantidad:</label>
        <input type="number" value="<?= $pedido['cantidad'] ?>" disabled>

        <label>Estado:</label>
        <select name="estado" required>
            <option value="pendiente" <?= $pedido['estado'] == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="enviado" <?= $pedido['estado'] == 'enviado' ? 'selected' : '' ?>>Enviado</option>
            <option value="entregado" <?= $pedido['estado'] == 'entregado' ? 'selected' : '' ?>>Entregado</option>
            <option value="cancelado" <?= $pedido['estado'] == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
        </select>

        <button type="submit">Actualizar Estado</button>
    </form>

    <a href="admin.php" class="volverBtn">Volver al panel</a>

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
                        <li><p>Si tienes alguna duda contacta a:</p></li>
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

    <script>
        const iconoMenu = document.getElementById("iconoMenu");
        const menuResponsive = document.getElementById("menuResponsive");
        if(iconoMenu && menuResponsive){
            iconoMenu.addEventListener("click", () => {
                menuResponsive.classList.toggle("activo");
            });
        }
    </script>
</body>
</html>
