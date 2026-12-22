
<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: estudiantes.php");
    exit;
}

$nombres = trim($_POST["nombres"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$dni = trim($_POST["dni"] ?? "");
$fecha = $_POST["fecha_nacimiento"] ?? "";
$correo = trim($_POST["correo"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");

$idEspecialidad = (int)($_POST["id_especialidad"] ?? 0);
$idTurno = (int)($_POST["id_turno"] ?? 0);
$anio = $_POST["anio_estudio"] ?? null;
$anioAcademico = (int)($_POST["anio_academico"] ?? 0);
$fechaMatricula = $_POST["fecha_matricula"] ?? "";

if (
    !$nombres || !$apellidos ||
    !preg_match('/^[0-9]{8}$/', $dni) ||
    !$fecha || !$idEspecialidad || !$idTurno ||
    !$fechaMatricula
) {
    die("Verifica los datos obligatorios del formulario.");
}

$consulta = $conexion->prepare(
    "SELECT duracion_anios FROM especialidades
     WHERE id_especialidad = ?"
);
$consulta->execute([$idEspecialidad]);
$especialidad = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$especialidad) {
    die("La especialidad seleccionada no existe.");
}

$duracion = (int)$especialidad['duracion_anios'];

if ($duracion === 2 && !in_array((int)$anio, [1, 2], true)) {
    die("Debes seleccionar primero o segundo año.");
}

if ($duracion === 1) {
    $anio = null;
} else {
    $anio = (int)$anio;
}

try {
    $conexion->beginTransaction();

    $sql = "INSERT INTO estudiantes
    (nombres, apellidos, dni, fecha_nacimiento,
     correo, direccion, telefono)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        $nombres, $apellidos, $dni, $fecha,
        $correo ?: null, $direccion ?: null, $telefono ?: null
    ]);

    $idEstudiante = $conexion->lastInsertId();

    $sqlMatricula = "INSERT INTO matriculas
    (id_estudiante, id_especialidad, id_turno,
     anio_estudio, anio_academico, fecha_matricula)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sqlMatricula);
    $stmt->execute([
        $idEstudiante,
        $idEspecialidad,
        $idTurno,
        $anio,
        $anioAcademico,
        $fechaMatricula
    ]);

    $conexion->commit();

    header("Location: estudiantes.php?mensaje=registrado");
    exit;

} catch (PDOException $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    if ($e->getCode() == "23000") {
        die("El DNI ya está registrado o los datos no cumplen una restricción.");
    }

    die("No se pudo registrar: " . $e->getMessage());
}
?>
