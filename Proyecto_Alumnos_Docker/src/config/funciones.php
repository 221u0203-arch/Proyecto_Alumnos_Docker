
<?php

function obtenerCursos(): array {
    return [
        1 => "PHP",
        2 => "ASP",
        3 => "JSP",
        4 => "Python"
    ];
}

function nombreCurso(int $codigo): string {
    $cursos = obtenerCursos();

    return $cursos[$codigo] ?? "No definido";
}
