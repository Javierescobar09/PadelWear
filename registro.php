<?php
session_start();

$bd = new PDO('mysql:host=localhost;dbname=padelwear', "root", "");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST["usuario"];
    $pass = password_hash($_POST["pass"], PASSWORD_DEFAULT);
    $rol = $_POST["rol"]; // admin o usuario

    $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $consulta->execute([$usuario]);

    if ($consulta->rowCount() > 0) {
        echo "<script>alert('Ese usuario ya existe'); window.location='registro.php';</script>";
        exit;
    }

    $insert = $bd->prepare("INSERT INTO usuarios (usuario, pass, rol) VALUES (?, ?, ?)");
    $insert->execute([$usuario, $pass, $rol]);

    echo "<script>alert('Usuario registrado correctamente'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registro - Padel Wear Shop</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="css/login.css" />

    <style>
        /* Estilo adicional para el select de rol */
        .contenedorprincipal select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            background-color: #fff;
            color: #333;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: border 0.3s, box-shadow 0.3s;
        }

        .contenedorprincipal select:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
            outline: none;
        }
    </style>
</head>

<body>
    <!-- CABECERA IGUAL QUE LOGIN -->
    <div class="cabecera1">

        <div class="contenedormenu">
            <ul class="menu">
            </ul>
        </div>

        <div class="logo">
            <a href="principal.php"><img src="img/padel_wearshop.png" alt="Padel Wear Shop Logo" /></a>
        </div>

        <?php
        if (isset($_SESSION["usuario"])) {
            $usuarioSesion = $_SESSION["usuario"];

            try {
                $consulta = $bd->prepare("SELECT * FROM usuarios WHERE usuario = ?");
                $consulta->execute([$usuarioSesion]);

                $usuarioDatos = $consulta->fetch();

                $nombreReal = $usuarioDatos ? $usuarioDatos["usuario"] : $usuarioSesion;
            } catch (Exception $e) {
                $nombreReal = $usuarioSesion;
            }

            echo "<div class='contenedorLogin'><div class='login'><h5>Hola, $nombreReal</h5></div></div>";
            echo "<div class='contenedorLogin'><div class='login'><a href='logout.php'>Logout <i class='bi bi-box-arrow-right'></i></a></div></div>";
        } else {
            echo "<div class='contenedorLogin'><div class='login'><a href='login.php'></a></div></div>";
        }
        ?>

        <div class="contenedorCesta">
            <div class="cesta">
                <a href="carrito.php"></i></a>
            </div>
        </div>

    </div>
    <br />

    <!-- CONTENIDO REGISTRO -->
    <div class="contenidoPagina">
        <div class="cajaPagina">
            <form method="post">
                <div class="Principal">
                    <div class="contenedorprincipal">
                        <h1>Registrarse</h1>
                        Usuario: <input type="text" name="usuario" required><br><br>
                        Contraseña: <input type="password" name="pass" required><br><br>

                        Rol:
                        <select name="rol">
                            <option value="usuario">Usuario</option>
                            <option value="admin">Administrador</option>
                        </select>

                        <br><br>
                        <input class="botonConfirmar" type="submit" value="Registrarse">
                    </div>
                </div>
            </form>
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>

    <!-- FOOTER IGUAL QUE LOGIN -->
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
