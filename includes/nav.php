
<?php
$pagina_actual = $pagina_actual ?? '';

function enlaceActivo($pagina, $actual) {
    return $pagina === $actual ? 'active' : '';
}

// Ajustar las rutas según la carpeta desde donde se carga el menú.
$ruta_base = (
    strpos($_SERVER['PHP_SELF'], '/admin/') !== false ||
    strpos($_SERVER['PHP_SELF'], '/clase5/') !== false
) ? '../' : '';

$seccion_servicios = ['servicios', 'manicura', 'semipermanente', 'unas-esculpidas'];
$servicios_activo = in_array($pagina_actual, $seccion_servicios);
?>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="<?= $ruta_base ?>index.php">
            Mely Nails
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false"
            aria-label="Abrir menú de navegación">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link <?= enlaceActivo('index', $pagina_actual) ?>"
                       href="<?= $ruta_base ?>index.php">
                        Inicio
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $servicios_activo ? 'active' : '' ?>"
                       href="<?= $ruta_base ?>servicios.php"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false">
                        Servicios
                    </a>

                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= $ruta_base ?>servicios.php">Todos los servicios</a></li>
                        <li><a class="dropdown-item" href="<?= $ruta_base ?>manicura.php">Manicura clásica</a></li>
                        <li><a class="dropdown-item" href="<?= $ruta_base ?>semipermanente.php">Semipermanente</a></li>
                        <li><a class="dropdown-item" href="<?= $ruta_base ?>unas-esculpidas.php">Uñas esculpidas</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>galeria.php">Galería</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>precios.php">Precios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>promociones.php">Promociones</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>sobre-nosotros.php">Nosotros</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>opiniones.php">Opiniones</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>preguntas-frecuentes.php">FAQ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>contacto.php">Contacto</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>login.php">Iniciar sesión</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= $ruta_base ?>registro.php">Registrarse</a>
                </li>

            </ul>

            <!-- Buscador público -->
            <form class="d-flex mt-2 mt-lg-0"
                  action="<?= $ruta_base ?>clase5/busqueda.php"
                  method="GET">

                <input
                    class="form-control me-2"
                    type="search"
                    name="q"
                    placeholder="Buscar servicio..."
                    aria-label="Buscar servicios"
                    required
                >

                <button class="btn btn-outline-primary" type="submit">
                    Buscar
                </button>

            </form>

        </div>
    </div>
</nav>
