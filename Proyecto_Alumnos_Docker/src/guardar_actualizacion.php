
<?php
require_once __DIR__ . "/config/conexion.php";

$emailNuevo = "";
$emailViejo = "";
$correcto = false;
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $mensaje = "Solicitud no válida. Utiliza el formulario de actualización.";
} else {
    $emailNuevo = trim($_POST["emailnuevo"] ?? "");
    $emailViejo = trim($_POST["emailviejo"] ?? "");

    if (
        !filter_var($emailNuevo, FILTER_VALIDATE_EMAIL) ||
        !filter_var($emailViejo, FILTER_VALIDATE_EMAIL)
    ) {
        $mensaje = "Ingresa correos electrónicos válidos.";
    } else {
        try {
            $stmt = $conexion->prepare(
                "UPDATE alumnos SET email = ? WHERE email = ?"
            );

            $stmt->bind_param("ss", $emailNuevo, $emailViejo);
            $stmt->execute();

            $correcto = $stmt->affected_rows > 0 ||
                        $emailNuevo === $emailViejo;

            $mensaje = $correcto
                ? "Se modificó el correo correctamente."
                : "No se pudo modificar. Verifica que el correo anterior exista y que el nuevo no esté registrado.";

            $stmt->close();

        } catch (mysqli_sql_exception $e) {
            $mensaje = "No se pudo modificar. Verifica que el correo nuevo no esté registrado.";
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Resultado de actualización</title>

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

    <!-- Resultado -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 text-center">

                        <h1 class="text-primary mb-4">
                            Resultado de actualización
                        </h1>

                        <div class="alert <?= $correcto ? 'alert-success' : 'alert-danger' ?>"
                             role="alert">

                            <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>

                        </div>

                        <div class="d-grid gap-2">
                            <a href="actualizar.html" class="btn btn-primary">
                                Actualizar otro alumno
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
