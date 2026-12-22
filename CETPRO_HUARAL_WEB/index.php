
<?php
require_once "conexion.php";

$totalEstudiantes = $conexion->query(
    "SELECT COUNT(*) FROM estudiantes"
)->fetchColumn();

$totalEspecialidades = $conexion->query(
    "SELECT COUNT(*) FROM especialidades"
)->fetchColumn();

$totalDocentes = $conexion->query(
    "SELECT COUNT(*) FROM docentes"
)->fetchColumn();

$totalMatriculas = $conexion->query(
    "SELECT COUNT(*) FROM matriculas WHERE estado='Matriculado'"
)->fetchColumn();

$ultimos = $conexion->query("
    SELECT e.nombres, e.apellidos, es.nombre AS especialidad,
           t.nombre_turno AS turno, m.anio_academico
    FROM matriculas m
    INNER JOIN estudiantes e ON m.id_estudiante=e.id_estudiante
    INNER JOIN especialidades es ON m.id_especialidad=es.id_especialidad
    INNER JOIN turnos t ON m.id_turno=t.id_turno
    ORDER BY m.id_matricula DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CETPRO Público Huaral | Sistema Académico</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="sidebar">

    <div class="logo">
        <img src="imagenes/insignia.png" alt="Insignia CETPRO">
        <div>
            <h2>CETPRO HUARAL</h2>
            <small>Sistema Académico</small>
        </div>
    </div>

    <p class="menu-titulo">MENÚ PRINCIPAL</p>

    <a href="index.php" class="activo">⌂ Inicio</a>
    <a href="estudiantes.php">♙ Estudiantes</a>
    <a href="especialidades.php">▤ Especialidades</a>
    <a href="docentes.php">♧ Docentes</a>
    <a href="reportes.php">▥ Reportes</a>

    <div class="sidebar-footer">
        <p>CETPRO Público Huaral</p>
        <small>Gestión Académica</small>
    </div>

</div>

<main class="contenido">

    <header class="topbar">
        <div>
            <h2>Panel principal</h2>
            <p>Bienvenido al sistema de gestión académica</p>
        </div>

        <div class="fecha">
            <span>PERÚ</span>
            <strong><?php echo date("d/m/Y"); ?></strong>
        </div>
    </header>

    <section class="bienvenida">
        <div>
            <span class="etiqueta">SISTEMA INSTITUCIONAL</span>
            <h1>Bienvenido al CETPRO Público Huaral</h1>
            <p>
                Plataforma de gestión académica para organizar
                estudiantes, especialidades, docentes y matrículas.
            </p>
            <a href="estudiantes.php" class="boton-principal">
                Gestionar estudiantes →
            </a>
        </div>
    </section>

    <h2 class="seccion-titulo">Resumen general</h2>

    <section class="estadisticas">

        <div class="tarjeta">
            <div class="icono azul">♙</div>
            <p>Estudiantes registrados</p>
            <h2><?= $totalEstudiantes ?></h2>
            <small>Base de datos institucional</small>
        </div>

        <div class="tarjeta">
            <div class="icono amarillo">▤</div>
            <p>Especialidades</p>
            <h2><?= $totalEspecialidades ?></h2>
            <small>Programas de formación</small>
        </div>

        <div class="tarjeta">
            <div class="icono verde">♧</div>
            <p>Docentes registrados</p>
            <h2><?= $totalDocentes ?></h2>
            <small>Personal docente</small>
        </div>

        <div class="tarjeta">
            <div class="icono morado">▣</div>
            <p>Matrículas activas</p>
            <h2><?= $totalMatriculas ?></h2>
            <small>Estudiantes matriculados</small>
        </div>

    </section>

    <section class="panel-inferior">

        <div class="tabla-panel">
            <h2>Últimas matrículas</h2>
            <p>Registros académicos recientes</p>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Especialidad</th>
                            <th>Turno</th>
                            <th>Año</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($ultimos as $fila): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($fila['nombres']." ".$fila['apellidos']) ?>
                            </td>
                            <td><?= htmlspecialchars($fila['especialidad']) ?></td>
                            <td><?= htmlspecialchars($fila['turno']) ?></td>
                            <td><?= htmlspecialchars($fila['anio_academico']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($ultimos) == 0): ?>
                        <tr>
                            <td colspan="4">Todavía no existen matrículas registradas.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="informacion">
            <h2>Información institucional</h2>
            <p>
                El CETPRO Público Huaral brinda formación técnica
                orientada al desarrollo de capacidades y habilidades
                para el ámbito laboral.
            </p>

            <div class="dato">
                <strong>Programas de formación</strong>
                <span>1 y 2 años</span>
            </div>

            <div class="dato">
                <strong>Turnos disponibles</strong>
                <span>Mañana y tarde</span>
            </div>

            <div class="dato">
                <strong>Modalidad</strong>
                <span>Formación técnica</span>
            </div>
        </div>

    </section>

    <footer>
        © <?= date("Y") ?> CETPRO Público Huaral |
        Sistema de Gestión Académica
    </footer>

</main>

</body>
</html>
