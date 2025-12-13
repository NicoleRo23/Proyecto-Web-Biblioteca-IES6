<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Biblioteca</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
    <div class="header-left">
        <h1>Panel de Gestión de Biblioteca</h1>
        <a href="dashboard.php" class="btn-inicio-header">
            <i class="fas fa-home"></i> Inicio
        </a>
    </div>
    <div class="usuario">
        <span>👤 <?php echo $_SESSION['usuario']; ?></span>
        <a href="logout.php">Cerrar sesión</a>
    </div>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard.php?page=socios"><i class="fas fa-users"></i> Gestión de Socios</a></li>
            <li><a href="dashboard.php?page=insumos"><i class="fas fa-boxes"></i> Gestión de Insumos</a></li>
            <li><a href="dashboard.php?page=prestamos"><i class="fas fa-book-reader"></i> Gestión de Préstamos</a></li>
            <li><a href="dashboard.php?page=devoluciones"><i class="fas fa-undo-alt"></i> Gestión de Devoluciones</a></li>
        </ul>
    </nav>

    <main>
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];
            switch ($page) {
                case 'socios':
                    include("socios.php");
                    break;
                case 'insumos':
                    include("insumos.php");
                    break;
                case 'prestamos':
                    include("prestamos.php");
                    break;
                case 'devoluciones':
                    include("devoluciones.php");
                    break;
                case 'editar_socio':
                    include("editar_socio.php");
                    break;
                case 'alta_insumo':
                    include("alta_insumo.php");
                    break;
                default:
                    echo "<p>Seleccione una opción del menú.</p>";
            }
        } else {
            // BIENVENIDA + BOTONES
            ?>
            <section class="dashboard-inicio">

                <div class="dash-header">
                    <p class="dash-bienvenida">
                        Bienvenido a la Biblioteca del Instituto de Educación Superior N°6 - Sede Perico
                    </p>
                    <h2>Seleccione una opción del Menú</h2>
                </div>

                <div class="dashboard-botones">
                    <a href="dashboard.php?page=socios" class="dash-btn">
                        <div class="dash-btn-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="dash-btn-title">Gestión de Socios</span>
                        <span class="dash-btn-desc">Altas, bajas y modificaciones de socios.</span>
                    </a>

                    <a href="dashboard.php?page=insumos" class="dash-btn">
                        <div class="dash-btn-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <span class="dash-btn-title">Gestión de Insumos</span>
                        <span class="dash-btn-desc">Control y administración de insumos.</span>
                    </a>

                    <a href="dashboard.php?page=prestamos" class="dash-btn">
                        <div class="dash-btn-icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <span class="dash-btn-title">Gestión de Préstamos</span>
                        <span class="dash-btn-desc">Registrar y controlar los préstamos.</span>
                    </a>

                    <a href="dashboard.php?page=devoluciones" class="dash-btn">
                        <div class="dash-btn-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <span class="dash-btn-title">Gestión de Devoluciones</span>
                        <span class="dash-btn-desc">Registrar devoluciones y actualizar estados.</span>
                    </a>
                </div>
            </section>
            <?php
        }
        ?>
    </main>
</body>
</html>