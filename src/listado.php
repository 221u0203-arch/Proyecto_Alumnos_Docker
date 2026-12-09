
<?php
require_once __DIR__ . "/config/conexion.php";
require_once __DIR__ . "/config/funciones.php";

$resultado = $conexion->query(
    "SELECT codigo, nombre, email, codigocurso
     FROM alumnos
     ORDER BY codigo"
);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Listado de Alumnos</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Sistema de Alumnos</a>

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
                    <a class="nav-link" href="alta.php">Registrar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="listado.php">Listado</a>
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

<!-- Contenido -->
<div class="container py-5">

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h1 class="text-primary mb-2">Listado de Alumnos</h1>

            <p class="text-secondary">
                Registros almacenados en la base de datos.
            </p>

            <div class="table-responsive">

                <table class="table table-striped table-hover table-bordered align-middle">

                    <thead class="table-primary">
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Curso</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($resultado->num_rows === 0): ?>

                            <tr>
                                <td colspan="4" class="text-center">
                                    Todavía no hay alumnos registrados.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php while ($reg = $resultado->fetch_assoc()): ?>

                                <tr>
                                    <td><?= (int)$reg["codigo"] ?></td>

                                    <td>
                                        <?= htmlspecialchars($reg["nombre"], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($reg["email"], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(nombreCurso((int)$reg["codigocurso"]), ENT_QUOTES, "UTF-8") ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

            <a href="index.php" class="btn btn-secondary mt-3">
                Regresar
            </a>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$conexion->close();
?>
