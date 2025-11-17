<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] !== "admin") {
    echo "<script>alert('Acceso denegado. Necesitas ser administrador.'); window.location='principal.php';</script>";
    exit;
}

$bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

$usuarios = $bd->query("SELECT id, usuario, rol FROM usuarios")->fetchAll();
$productos = $bd->query("SELECT * FROM productos")->fetchAll();
$pedidos = $bd->query("
    SELECT pedidos.id, usuarios.usuario, productos.nombre, pedidos.cantidad, pedidos.fecha_pedido, pedidos.estado
    FROM pedidos
    INNER JOIN usuarios ON pedidos.id_usuario = usuarios.id
    INNER JOIN productos ON pedidos.id_producto = productos.id
    ORDER BY pedidos.fecha_pedido DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador - Padel Wearshop</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        h1,
        h2 {
            text-align: center;
            color: #333;
            margin-top: 20px;
            margin-bottom: 15px;
        }

        .contenedorCentral {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .tablaEnlaces {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .tabLink {
            padding: 10px 20px;
            background-color: #ddd;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            border: none;
            transition: 0.3s;
        }

        .tabLink.active {
            background-color: #27ae60;
            color: #fff;
        }

        .tabLink:hover {
            background-color: #1e874b;
            color: #fff;
        }

        .tablaContainer {
            width: 100%;
            margin-bottom: 50px;
            overflow-x: auto;
            display: none;
        }

        .tablaContainer.active {
            display: block;
        }

        .tablaAdmin {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border: 2px solid #999;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            min-width: 600px;
        }

        .tablaAdmin th,
        .tablaAdmin td {
            padding: 10px 15px;
            text-align: left;
            border: 1px solid #999;
        }

        .tablaAdmin th {
            background-color: #d3d3d3;
            color: #333;
            font-weight: 600;
        }

        .tablaAdmin tr:hover {
            background-color: #f9f9f9;
        }

        .tablaAdmin td {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .volverBtn {
            display: block;
            width: 150px;
            margin: 30px auto 50px auto;
            text-align: center;
            padding: 10px 0;
            background-color: #27ae60;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .volverBtn:hover {
            background-color: #1e874b;
        }

        @media (max-width: 768px) {
            .tablaAdmin {
                min-width: 500px;
            }

            .tablaAdmin th,
            .tablaAdmin td {
                padding: 8px 10px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .tablaAdmin {
                min-width: 400px;
            }

            .tablaAdmin th,
            .tablaAdmin td {
                padding: 6px 8px;
                font-size: 12px;
            }
        }

        .accionBtn {
            padding: 5px 10px;
            margin: 0 3px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
        }

        .accionBtn.editar {
            background-color: #2980b9;
        }

        .accionBtn.editar:hover {
            background-color: #1c5d8b;
        }

        .accionBtn.eliminar {
            background-color: #c0392b;
        }

        .accionBtn.eliminar:hover {
            background-color: #80231a;
        }

        .accionBtn {
            padding: 5px 10px;
            margin-right: 5px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: 0.3s;
        }

        .accionBtn.editar {
            background-color: #27ae60;
        }

        .accionBtn.editar:hover {
            background-color: #1e874b;
        }

        .accionBtn.eliminar {
            background-color: #e74c3c;
        }

        .accionBtn.eliminar:hover {
            background-color: #c0392b;
        }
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
            if ($rol === "admin")
                echo "<div class='contenedorLogin'><div class='login'><a href='admin.php'>Panel Administrador</a></div></div>";
            echo "<div class='contenedorLogin'><div class='login'><a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a></div></div>";
        } else {
            echo "<div class='contenedorLogin'><div class='login'><a href='login.php'>Login</a></div></div>";
        }
        ?>

        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php"><i class="fa-solid fa-cart-shopping"></i>
                    <?php $cantidad = count($_SESSION["carrito"]);
                    if ($cantidad > 0)
                        echo "<span class='contadorCarrito'>$cantidad</span>"; ?>
                </a>
            </div>
        </div>
    </div>

    <nav class="menuResponsive" id="menuResponsive">
        <ul class="menuProducto">
            <li><a href="productos.php">Productos</a></li>
            <li><a href="pedidos.php">Pedidos</a></li>
            <?php if (isset($rol) && $rol === "admin")
                echo '<li><a href="admin.php">Panel Administrador</a></li>'; ?>
            <li><a href="carrito.php">Carrito</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO -->
    <div class="contenidoPagina">
        <div class="contenedorCentral">
            <h1>Panel de Administración</h1>

            <!-- BOTONES DE PESTAÑAS -->
            <div class="tablaEnlaces">
                <button class="tabLink active" data-tab="usuarios">Usuarios</button>
                <button class="tabLink" data-tab="productos">Productos</button>
                <button class="tabLink" data-tab="pedidos">Pedidos</button>
            </div>

            <!-- TABLAS -->
            <div class="tablaContainer active" id="usuarios">
                <h2>Usuarios</h2>
                <table class="tablaAdmin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= $u['usuario'] ?></td>
                                <td><?= $u['rol'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TABLA PRODUCTOS -->
            <div class="tablaContainer" id="productos">
                <h2>Productos</h2>
                <table class="tablaAdmin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= $p['nombre'] ?></td>
                                <td><?= number_format($p['precio'], 2, ',', '.') ?>€</td>
                                <td><?= $p['stock'] ?></td>
                                <td>
                                    <a href="editar_producto.php?id=<?= $p['id'] ?>" class="accionBtn editar">Editar</a>
                                    <a href="eliminar_producto.php?id=<?= $p['id'] ?>" class="accionBtn eliminar"
                                        onclick="return confirm('¿Seguro que quieres eliminar este producto?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- TABLA PEDIDOS -->
            <div class="tablaContainer" id="pedidos">
                <h2>Pedidos</h2>
                <table class="tablaAdmin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= $p['usuario'] ?></td>
                                <td><?= $p['nombre'] ?></td>
                                <td><?= $p['cantidad'] ?></td>
                                <td><?= $p['fecha_pedido'] ?></td>
                                <td><?= $p['estado'] ?></td>
                                <td>
                                    <!-- Botón para cambiar estado -->
                                    <a href="editar_pedido.php?id=<?= $p['id'] ?>" class="accionBtn editar">Editar</a>
                                    <!-- Botón para cancelar -->
                                    <a href="eliminar_pedido.php?id=<?= $p['id'] ?>" class="accionBtn eliminar"
                                        onclick="return confirm('¿Seguro que quieres cancelar este pedido?');">Cancelar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <a href="principal.php" class="volverBtn">Volver</a>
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
                        <li>
                            <p>Si tienes alguna duda contacta a:</p>
                        </li>
                        <li>
                            <p>padelwearshop@gmail.com</p>
                        </li>
                        <li>
                            <p>645852359</p>
                        </li>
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
        const tabLinks = document.querySelectorAll('.tabLink');
        const tabContents = document.querySelectorAll('.tablaContainer');

        tabLinks.forEach(link => {
            link.addEventListener('click', () => {
                tabLinks.forEach(l => l.classList.remove('active'));
                tabContents.forEach(tc => tc.classList.remove('active'));

                link.classList.add('active');
                document.getElementById(link.dataset.tab).classList.add('active');
            });
        });

        // Menu responsive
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