
<?php
require_once __DIR__ . "/config/funciones.php";

$cursos = obtenerCursos();
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Alta de Alumnos</title>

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
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="alta.php">Registrar</a>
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

<!-- Formulario -->
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm border-0">

                <div class="card-body p-4">

                    <h1 class="text-primary text-center mb-3">
                        Alta de Alumnos
                    </h1>

                    <p class="text-secondary text-center mb-4">
                        Registra los datos del nuevo alumno.
                    </p>

                    <form action="add.php" method="post">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre:
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                maxlength="50"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="mail" class="form-label">
                                Correo electrónico:
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="mail"
                                name="mail"
                                maxlength="70"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="codigocurso" class="form-label">
                                Seleccione el curso:
                            </label>

                            <select
                                class="form-select"
                                id="codigocurso"
                                name="codigocurso"
                                required
                            >
                                <option value="">
                                    Selecciona un curso
                                </option>

                                <?php foreach ($cursos as $codigo => $nombre): ?>

                                    <option value="<?= (int)$codigo ?>">
                                        <?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="d-grid gap-2">

                            <button type="submit" class="btn btn-primary">
                                Registrar alumno
                            </button>

                            <a href="index.php" class="btn btn-secondary">
                                Regresar
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
