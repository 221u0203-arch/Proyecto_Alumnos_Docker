
<?php
require_once __DIR__ . "/config/conexion.php";
require_once __DIR__ . "/config/funciones.php";

$email = "";
$alumno = null;
$mensaje = "";
$eliminado = false;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    $mensaje = "Utiliza el formulario para buscar al alumno.";

} else {

    $email = trim($_POST["mail"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Ingresa un correo electrónico válido.";

    } elseif (($_POST["accion"] ?? "") === "confirmar") {

        // Segundo paso: eliminar solamente si el usuario confirma.
        $stmt = $conexion->prepare(
            "DELETE FROM alumnos WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $eliminado = $stmt->affected_rows > 0;

        $mensaje = $eliminado
            ? "El alumno fue eliminado correctamente."
            : "No se encontró el alumno para eliminar.";

        $stmt->close();

    } else {

        // Primer paso: buscar y mostrar los datos del alumno.
        $stmt = $conexion->prepare(
            "SELECT codigo, nombre, email, codigocurso
             FROM alumnos
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $alumno = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$alumno) {
            $mensaje = "No existe un alumno con ese correo.";
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Confirmar eliminación</title>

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
                <a class="nav-link active" href="borrar.html">Eliminar</a>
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
                            Eliminar Alumno
                        </h1>

                        <?php if ($alumno): ?>

                            <div class="alert alert-warning" role="alert">
                                Verifica los datos antes de eliminar este registro.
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
                                    <strong>Correo:</strong>
                                    <?= htmlspecialchars($alumno["email"], ENT_QUOTES, "UTF-8") ?>
                                </li>

                                <li class="list-group-item">
                                    <strong>Curso:</strong>
                                    <?= htmlspecialchars(nombreCurso((int)$alumno["codigocurso"]), ENT_QUOTES, "UTF-8") ?>
                                </li>

                            </ul>

                            <div class="alert alert-danger" role="alert">
                                ¿Estás seguro de que deseas eliminar este alumno?
                                Esta acción no se puede deshacer.
                            </div>

                            <form action="borrar.php" method="post">

                                <input
                                    type="hidden"
                                    name="mail"
                                    value="<?= htmlspecialchars($alumno["email"], ENT_QUOTES, "UTF-8") ?>">

                                <input
                                    type="hidden"
                                    name="accion"
                                    value="confirmar">

                                <div class="d-grid gap-2">

                                    <button type="submit" class="btn btn-danger">
                                        Sí, eliminar definitivamente
                                    </button>

                                    <a href="borrar.html" class="btn btn-secondary">
                                        Cancelar
                                    </a>

                                </div>

                            </form>

                        <?php else: ?>

                            <div class="alert <?= $eliminado ? 'alert-success' : 'alert-warning' ?>"
                                 role="alert">

                                <?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?>

                            </div>

                            <div class="d-grid gap-2">

                                <a href="borrar.html" class="btn btn-primary">
                                    Buscar otro alumno
                                </a>

                                <a href="index.php" class="btn btn-secondary">
                                    Regresar al menú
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
