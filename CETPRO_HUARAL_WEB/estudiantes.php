
<?php
require_once "conexion.php";

$especialidades = $conexion->query(
    "SELECT id_especialidad, nombre, duracion_anios
     FROM especialidades ORDER BY nombre"
)->fetchAll(PDO::FETCH_ASSOC);

$turnos = $conexion->query(
    "SELECT * FROM turnos"
)->fetchAll(PDO::FETCH_ASSOC);

$estudiantes = $conexion->query("
    SELECT e.*, m.id_matricula, m.anio_estudio,
           es.nombre AS especialidad, es.duracion_anios,
           t.nombre_turno AS turno
    FROM estudiantes e
    LEFT JOIN matriculas m ON e.id_estudiante=m.id_estudiante
    LEFT JOIN especialidades es ON m.id_especialidad=es.id_especialidad
    LEFT JOIN turnos t ON m.id_turno=t.id_turno
    ORDER BY e.id_estudiante DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Estudiantes | CETPRO Huaral</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <img src="imagenes/insignia.png" alt="Insignia">
        <div><h2>CETPRO HUARAL</h2><small>Sistema Académico</small></div>
    </div>
    <p class="menu-titulo">MENÚ PRINCIPAL</p>
    <a href="index.php">⌂ Inicio</a>
    <a href="estudiantes.php" class="activo">♙ Estudiantes</a>
    <a href="especialidades.php">▤ Especialidades</a>
    <a href="docentes.php">♧ Docentes</a>
    <a href="reportes.php">▥ Reportes</a>
</div>

<main class="contenido">
<header class="topbar">
    <div>
        <h2>Gestión de estudiantes</h2>
        <p>Registro y administración de alumnos</p>
    </div>
</header>

<section class="formulario-panel">
    <h2>Registrar nuevo estudiante</h2>
    <p>Completa los datos personales y académicos.</p>

    <form action="guardar_estudiante.php" method="POST" class="formulario">

        <div class="campo">
            <label>Nombres</label>
            <input type="text" name="nombres" required maxlength="100">
        </div>

        <div class="campo">
            <label>Apellidos</label>
            <input type="text" name="apellidos" required maxlength="100">
        </div>

        <div class="campo">
            <label>DNI</label>
            <input type="text" name="dni" maxlength="8"
                   pattern="[0-9]{8}" inputmode="numeric" required>
        </div>

        <div class="campo">
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento"
                   max="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="campo">
            <label>Correo electrónico</label>
            <input type="email" name="correo" maxlength="120">
        </div>

        <div class="campo">
            <label>Teléfono</label>
            <input type="text" name="telefono" maxlength="15">
        </div>

        <div class="campo completo">
            <label>Dirección</label>
            <input type="text" name="direccion" maxlength="200">
        </div>

        <div class="campo">
            <label>Especialidad</label>
            <select name="id_especialidad" id="especialidad" required>
                <option value="">Seleccionar especialidad</option>
                <?php foreach ($especialidades as $e): ?>
                    <option value="<?= $e['id_especialidad'] ?>"
                        data-duracion="<?= $e['duracion_anios'] ?>">
                        <?= htmlspecialchars($e['nombre']) ?>
                        (<?= $e['duracion_anios'] ?> año<?= $e['duracion_anios'] == 1 ? '' : 's' ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label>Turno</label>
            <select name="id_turno" required>
                <option value="">Seleccionar turno</option>
                <?php foreach ($turnos as $t): ?>
                    <option value="<?= $t['id_turno'] ?>">
                        <?= htmlspecialchars($t['nombre_turno']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo" id="campo-anio">
            <label>Año de estudios</label>
            <select name="anio_estudio" id="anio_estudio">
                <option value="">Seleccionar año</option>
                <option value="1">Primer año</option>
                <option value="2">Segundo año</option>
            </select>
        </div>

        <div class="campo">
            <label>Año académico</label>
            <input type="number" name="anio_academico"
                   min="2020" max="2100"
                   value="<?= date('Y') ?>" required>
        </div>

        <div class="campo">
            <label>Fecha de matrícula</label>
            <input type="date" name="fecha_matricula"
                   value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="campo completo">
            <button type="submit" class="boton-principal">
                + Registrar estudiante
            </button>
        </div>

    </form>
</section>

<section class="tabla-panel">
    <h2>Estudiantes registrados</h2>
    <p>Listado general de alumnos</p>

    <input type="search" id="buscador"
           class="buscador"
           placeholder="Buscar por nombre, DNI o especialidad...">

    <div class="tabla-contenedor">
        <table id="tabla-estudiantes">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estudiante</th>
                    <th>DNI</th>
                    <th>Especialidad</th>
                    <th>Turno</th>
                    <th>Año</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($estudiantes as $e): ?>
                <tr>
                    <td><?= $e['id_estudiante'] ?></td>
                    <td><?= htmlspecialchars($e['nombres'].' '.$e['apellidos']) ?></td>
                    <td><?= htmlspecialchars($e['dni']) ?></td>
                    <td><?= htmlspecialchars($e['especialidad'] ?? 'Sin matrícula') ?></td>
                    <td><?= htmlspecialchars($e['turno'] ?? '-') ?></td>
                    <td>
                        <?php
                        if ($e['duracion_anios'] == 1) {
                            echo 'Único año';
                        } elseif ($e['duracion_anios'] == 2) {
                            echo $e['anio_estudio'] == 1 ? 'Primero' :
                                 ($e['anio_estudio'] == 2 ? 'Segundo' : '-');
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="acciones">
                        <a class="accion-editar"
                           href="editar_estudiante.php?id=<?= $e['id_estudiante'] ?>">
                           Editar
                        </a>
                        <a class="accion-eliminar"
                           href="eliminar_estudiante.php?id=<?= $e['id_estudiante'] ?>"
                           onclick="return confirm('¿Deseas eliminar este estudiante y sus matrículas?')">
                           Eliminar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

</main>

<script>
const especialidad = document.getElementById('especialidad');
const campoAnio = document.getElementById('campo-anio');
const anio = document.getElementById('anio_estudio');

function actualizarAnio() {
    const opcion = especialidad.options[especialidad.selectedIndex];
    const duracion = opcion.dataset.duracion;

    if (duracion === '2') {
        campoAnio.style.display = 'block';
        anio.required = true;
    } else {
        campoAnio.style.display = 'none';
        anio.required = false;
        anio.value = '';
    }
}

especialidad.addEventListener('change', actualizarAnio);
actualizarAnio();

document.getElementById('buscador').addEventListener('input', function() {
    const texto = this.value.toLowerCase();
    document.querySelectorAll('#tabla-estudiantes tbody tr').forEach(fila => {
        fila.style.display = fila.textContent.toLowerCase().includes(texto)
            ? '' : 'none';
    });
});
</script>

</body>
</html>
