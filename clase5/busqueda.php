
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buscar servicios | Mely Nails</title>
</head>

<body>

    <h1>Buscar servicios</h1>

    <form id="form-busqueda" method="GET" action="busqueda.php">

        <input
            type="text"
            id="busqueda"
            name="q"
            placeholder="Buscar un servicio..."
        >

        <button type="submit">Buscar</button>

    </form>

    <section id="resultados">
        <p>Ingresá un servicio para comenzar la búsqueda.</p>
    </section>

    <script src="../js/busqueda.js"></script>

</body>

</html>
