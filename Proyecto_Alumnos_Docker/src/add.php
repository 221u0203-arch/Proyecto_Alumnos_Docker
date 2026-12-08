
<?php
require_once __DIR__ . "/config/conexion.php";
require_once __DIR__ . "/config/funciones.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: alta.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$email = trim($_POST["mail"] ?? "");
$curso = filter_input(INPUT_POST, "codigocurso", FILTER_VALIDATE_INT);

if (
    $nombre === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !is_int($curso) ||
    !array_key_exists($curso, obtenerCursos())
) {
    $mensaje = "Verifica el nombre, el correo y el curso seleccionado.";
    $clase = "danger";
} else {
    try {
        $stmt = $conexion->prepare(
            "INSERT INTO alumnos (nombre, email, codigocurso)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("ssi", $nombre, $email, $curso);
        $stmt->execute();

        $mensaje = "El alumno fue dado de alta correctamente.";
        $clase = "success";

        $stmt->close();

    } catch (mysqli_sql_exception $e) {
        $mensaje = $e->getCode() === 1062
            ? "Ya existe un alumno registrado con ese correo."
            : "No se pudo registrar el alumno.";

        $clase = "danger";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Resultado del registro</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Sistema de Alumnos
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Inicio</a>
            <a class="nav-link" href="alta.php">Registrar</a>
            <a class="nav-link" href="listado.php">Listado</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">

                    <h1 class="text-primary mb-4">
                        Resultado del registro
                    </h1>

                    <div class="alert alert-<?= $clase ?>" role="alert">
                        <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>
                    </div>

                    <div class="d-grid gap-2">

                        <a href="alta.php" class="btn btn-primary">
                            Registrar otro alumno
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$conexion->close();
?>
