
<?php
require_once __DIR__ . "/config/conexion.php";
require_once __DIR__ . "/config/funciones.php";

$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["mail"] ?? "");
}

$alumno = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $error = "Solicitud no válida. Utiliza el formulario de consulta.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Ingresa un correo electrónico válido.";
} else {
    $stmt = $conexion->prepare(
        "SELECT codigo, nombre, email, codigocurso
         FROM alumnos
         WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $alumno = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Resultado de consulta</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Menú de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Sistema de Alumnos</a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Inicio</a>
                <a class="nav-link" href="alta.php">Registrar</a>
                <a class="nav-link" href="listado.php">Listado</a>
                <a class="nav-link active" href="consulta.html">Consultar</a>
            </div>
        </div>
    </nav>

    <!-- Resultado -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h1 class="text-primary text-center mb-4">
                            Resultado de consulta
                        </h1>

                        <?php if ($error !== ""): ?>

                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                            </div>

                        <?php elseif ($alumno): ?>

                            <div class="alert alert-success" role="alert">
                                Alumno encontrado correctamente.
                            </div>

                            <ul class="list-group mb-4">

                                <li class="list-group-item">
                                    <strong>Código:</strong>
                                    <?= (int)$alumno["codigo"] ?>
                                </li>

                                <li class="list-group-item">
                                    <strong>Nombre:</strong>
                                    <?= htmlspecialchars($alumno["nombre"], ENT_QUOTES, "UTF-8") ?>
                                </li>

                                <li class="list-group-item">
                                    <strong>Email:</strong>
                                    <?= htmlspecialchars($alumno["email"], ENT_QUOTES, "UTF-8") ?>
                                </li>

                                <li class="list-group-item">
                                    <strong>Curso:</strong>
                                    <?= htmlspecialchars(nombreCurso((int)$alumno["codigocurso"]), ENT_QUOTES, "UTF-8") ?>
                                </li>

                            </ul>

                        <?php else: ?>

                            <div class="alert alert-warning" role="alert">
                                No existe un alumno con ese correo.
                            </div>

                        <?php endif; ?>

                        <div class="d-grid gap-2">
                            <a href="consulta.html" class="btn btn-primary">
                                Buscar otro alumno
                            </a>

                            <a href="index.php" class="btn btn-secondary">
                                Regresar al menú
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$conexion->close();
?>
