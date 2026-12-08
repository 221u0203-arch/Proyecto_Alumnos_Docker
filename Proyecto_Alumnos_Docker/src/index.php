
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistema de Alumnos</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Sistema de Alumnos
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="alta.php">Registrar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="listado.php">Listado</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="consulta.html">Consultar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="borrar.html">Eliminar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="actualizar.html">Actualizar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-body text-center p-5">

            <h1 class="text-primary mb-3">
                Bienvenido al Sistema de Alumnos
            </h1>

            <p class="lead text-secondary">
                Administración de registros escolares.
            </p>

            <p>
                Selecciona una opción del menú para comenzar.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">

                <a href="alta.php" class="btn btn-primary">
                    Alta de alumnos
                </a>

                <a href="listado.php" class="btn btn-success">
                    Listado de alumnos
                </a>

                <a href="consulta.html" class="btn btn-info">
                    Consultar alumno
                </a>

                <a href="borrar.html" class="btn btn-danger">
                    Eliminar alumno
                </a>

                <a href="actualizar.html" class="btn btn-warning">
                    Actualizar correo
                </a>

            </div>

        </div>
    </div>

</div>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
