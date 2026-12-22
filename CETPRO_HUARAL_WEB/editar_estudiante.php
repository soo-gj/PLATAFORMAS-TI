
<?php
require_once "conexion.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conexion->prepare("
    SELECT e.*, m.id_matricula, m.id_especialidad,
           m.id_turno, m.anio_estudio, m.anio_academico,
           m.fecha_matricula
    FROM estudiantes e
    LEFT JOIN matriculas m ON e.id_estudiante=m.id_estudiante
    WHERE e.id_estudiante=?
    ORDER BY m.id_matricula DESC
    LIMIT 1
");
$stmt->execute([$id]);
$e = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$e) die("Estudiante no encontrado.");

$especialidades = $conexion->query(
    "SELECT * FROM especialidades ORDER BY nombre"
)->fetchAll(PDO::FETCH_ASSOC);

$turnos = $conexion->query(
    "SELECT * FROM turnos"
)->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombres = trim($_POST['nombres']);
    $apellidos = trim($_POST['apellidos']);
    $dni = trim($_POST['dni']);
    $fecha = $_POST['fecha_nacimiento'];
    $correo = trim($_POST['correo']);
    $direccion = trim($_POST['direccion']);
    $telefono = trim($_POST['telefono']);

    $idEspecialidad = (int)$_POST['id_especialidad'];
    $idTurno = (int)$_POST['id_turno'];
    $anio = $_POST['anio_estudio'] ?? null;
    $anioAcademico = (int)$_POST['anio_academico'];
    $fechaMatricula = $_POST['fecha_matricula'];

    $stmt = $conexion->prepare(
        "SELECT duracion_anios FROM especialidades WHERE id_especialidad=?"
    );
    $stmt->execute([$idEspecialidad]);
    $duracion = $stmt->fetchColumn();

    if (!$duracion) die("Especialidad no válida.");

    if ($duracion == 2 && !in_array((int)$anio, [1, 2], true)) {
        die("Selecciona el año de estudios.");
    }

    $anio = $duracion == 1 ? null : (int)$anio;

    try {
        $conexion->beginTransaction();

        $stmt = $conexion->prepare("
            UPDATE estudiantes SET
            nombres=?, apellidos=?, dni=?, fecha_nacimiento=?,
            correo=?, direccion=?, telefono=?
            WHERE id_estudiante=?
        ");

        $stmt->execute([
            $nombres, $apellidos, $dni, $fecha,
            $correo ?: null, $direccion ?: null,
            $telefono ?: null, $id
        ]);

        if ($e['id_matricula']) {
            $stmt = $conexion->prepare("
                UPDATE matriculas SET
                id_especialidad=?, id_turno=?,
                anio_estudio=?, anio_academico=?,
                fecha_matricula=?
                WHERE id_matricula=?
            ");

            $stmt->execute([
                $idEspecialidad, $idTurno, $anio,
                $anioAcademico, $fechaMatricula,
                $e['id_matricula']
            ]);
        } else {
            $stmt = $conexion->prepare("
                INSERT INTO matriculas
                (id_estudiante,id_especialidad,id_turno,
                anio_estudio,anio_academico,fecha_matricula)
                VALUES (?,?,?,?,?,?)
            ");

            $stmt->execute([
                $id, $idEspecialidad, $idTurno,
                $anio, $anioAcademico, $fechaMatricula
            ]);
        }

        $conexion->commit();
        header("Location: estudiantes.php?mensaje=editado");
        exit;

    } catch (PDOException $ex) {
        if ($conexion->inTransaction()) $conexion->rollBack();
        die("Error al actualizar: " . $ex->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar estudiante</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<main class="contenido pagina-edicion">
    <section class="formulario-panel">
        <h2>Editar estudiante</h2>
        <p>Actualiza los datos personales y académicos.</p>

        <form method="POST" class="formulario">
            <div class="campo">
                <label>Nombres</label>
                <input name="nombres" value="<?= htmlspecialchars($e['nombres']) ?>" required>
            </div>

            <div class="campo">
                <label>Apellidos</label>
                <input name="apellidos" value="<?= htmlspecialchars($e['apellidos']) ?>" required>
            </div>

            <div class="campo">
                <label>DNI</label>
                <input name="dni" maxlength="8" pattern="[0-9]{8}"
                       value="<?= htmlspecialchars($e['dni']) ?>" required>
            </div>

            <div class="campo">
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento"
                       value="<?= htmlspecialchars($e['fecha_nacimiento']) ?>" required>
            </div>

            <div class="campo">
                <label>Correo</label>
                <input type="email" name="correo"
                       value="<?= htmlspecialchars($e['correo'] ?? '') ?>">
            </div>

            <div class="campo">
                <label>Teléfono</label>
                <input name="telefono"
                       value="<?= htmlspecialchars($e['telefono'] ?? '') ?>">
            </div>

            <div class="campo completo">
                <label>Dirección</label>
                <input name="direccion"
                       value="<?= htmlspecialchars($e['direccion'] ?? '') ?>">
            </div>

            <div class="campo">
                <label>Especialidad</label>
                <select name="id_especialidad" id="especialidad" required>
                    <?php foreach ($especialidades as $esp): ?>
                    <option value="<?= $esp['id_especialidad'] ?>"
                        data-duracion="<?= $esp['duracion_anios'] ?>"
                        <?= $esp['id_especialidad'] == $e['id_especialidad'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($esp['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Turno</label>
                <select name="id_turno" required>
                    <?php foreach ($turnos as $t): ?>
                    <option value="<?= $t['id_turno'] ?>"
                        <?= $t['id_turno'] == $e['id_turno'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['nombre_turno']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo" id="campo-anio">
                <label>Año de estudios</label>
                <select name="anio_estudio" id="anio_estudio">
                    <option value="1" <?= $e['anio_estudio'] == 1 ? 'selected' : '' ?>>Primero</option>
                    <option value="2" <?= $e['anio_estudio'] == 2 ? 'selected' : '' ?>>Segundo</option>
                </select>
            </div>

            <div class="campo">
                <label>Año académico</label>
                <input type="number" name="anio_academico"
                       value="<?= htmlspecialchars($e['anio_academico'] ?? date('Y')) ?>"
                       min="2020" max="2100" required>
            </div>

            <div class="campo">
                <label>Fecha de matrícula</label>
                <input type="date" name="fecha_matricula"
                       value="<?= htmlspecialchars($e['fecha_matricula'] ?? date('Y-m-d')) ?>" required>
            </div>

            <div class="campo completo">
                <button class="boton-principal">Guardar cambios</button>
                <a href="estudiantes.php" class="boton-secundario">Volver</a>
            </div>
        </form>
    </section>
</main>

<script>
const esp = document.getElementById('especialidad');
const campo = document.getElementById('campo-anio');
const anio = document.getElementById('anio_estudio');

function mostrarAnio() {
    const duracion = esp.options[esp.selectedIndex].dataset.duracion;
    campo.style.display = duracion === '2' ? 'block' : 'none';
    anio.required = duracion === '2';
    if (duracion !== '2') anio.value = '';
}
esp.addEventListener('change', mostrarAnio);
mostrarAnio();
</script>
</body>
</html>
