
<?php
require_once __DIR__ . "/config/conexion.php";

$email = "";
$alumno = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $error = "Solicitud no válida. Utiliza el formulario de actualización.";
} else {
    $email = trim($_POST["mail"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Ingresa un correo electrónico válido.";
    } else {
        $stmt = $conexion->prepare(
            "SELECT nombre, email FROM alumnos WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $alumno = $stmt->get_result()->fetch_assoc();

        $stmt->close();
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Modificar Alumno</title>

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
                <a class="nav-link" href="consulta.html">Consultar</a>
                <a class="nav-link" href="borrar.html">Eliminar</a>
                <a class="nav-link active" href="actualizar.html">Actualizar</a>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <h1 class="text-primary text-center mb-4">
                            Modificar Alumno
                        </h1>

                        <?php if ($error !== ""): ?>

                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="actualizar.html" class="btn btn-primary">
                                    Intentar de nuevo
                                </a>

                                <a href="index.php" class="btn btn-secondary">
                                    Regresar
                                </a>
                            </div>

                        <?php elseif ($alumno): ?>

                            <div class="alert alert-success" role="alert">
                                Alumno encontrado correctamente.
                            </div>

                            <p class="mb-4">
                                Alumno:
                                <strong>
                                    <?= htmlspecialchars($alumno["nombre"], ENT_QUOTES, "UTF-8") ?>
                                </strong>
                            </p>

                            <form action="guardar_actualizacion.php" method="post">

                                <div class="mb-3">
                                    <label for="emailnuevo" class="form-label">
                                        Ingrese el nuevo correo electrónico:
                                    </label>

                                    <input
                                        id="emailnuevo"
                                        type="email"
                                        class="form-control"
                                        name="emailnuevo"
                                        maxlength="70"
                                        value="<?= htmlspecialchars($alumno["email"], ENT_QUOTES, "UTF-8") ?>"
                                        required>
                                </div>

                                <input
                                    type="hidden"
                                    name="emailviejo"
                                    value="<?= htmlspecialchars($alumno["email"], ENT_QUOTES, "UTF-8") ?>">

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        Modificar correo
                                    </button>

                                    <a href="index.php" class="btn btn-secondary">
                                        Regresar
                                    </a>
                                </div>

                            </form>

                        <?php else: ?>

                            <div class="alert alert-warning" role="alert">
                                No existe un alumno con ese correo.
                            </div>

                            <div class="d-grid gap-2">
                                <a href="actualizar.html" class="btn btn-primary">
                                    Intentar de nuevo
                                </a>

                                <a href="index.php" class="btn btn-secondary">
                                    Regresar
                                </a>
                            </div>

                        <?php endif; ?>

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
