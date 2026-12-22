
<?php
require_once "conexion.php";

$porEspecialidad = $conexion->query("
    SELECT es.nombre, COUNT(m.id_matricula) AS total
    FROM especialidades es
    LEFT JOIN matriculas m
    ON es.id_especialidad=m.id_especialidad
    AND m.estado='Matriculado'
    GROUP BY es.id_especialidad
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_ASSOC);

$porTurno = $conexion->query("
    SELECT t.nombre_turno, COUNT(m.id_matricula) AS total
    FROM turnos t
    LEFT JOIN matriculas m
    ON t.id_turno=m.id_turno
    AND m.estado='Matriculado'
    GROUP BY t.id_turno
")->fetchAll(PDO::FETCH_ASSOC);

$porAnio = $conexion->query("
    SELECT m.anio_estudio, es.nombre,
           COUNT(*) AS total
    FROM matriculas m
    INNER JOIN especialidades es
    ON m.id_especialidad=es.id_especialidad
    WHERE m.estado='Matriculado'
    AND es.duracion_anios=2
    GROUP BY m.anio_estudio, es.id_especialidad
    ORDER BY es.nombre, m.anio_estudio
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reportes | CETPRO Huaral</title>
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
    <a href="estudiantes.php">♙ Estudiantes</a>
    <a href="especialidades.php">▤ Especialidades</a>
    <a href="docentes.php">♧ Docentes</a>
    <a href="reportes.php" class="activo">▥ Reportes</a>
</div>

<main class="contenido">

<header class="topbar">
    <div>
        <h2>Reportes académicos</h2>
        <p>Resumen de la información institucional</p>
    </div>
    <button onclick="window.print()" class="boton-principal">Imprimir reporte</button>
</header>

<section class="tabla-panel">
    <h2>Estudiantes por especialidad</h2>
    <div class="tabla-contenedor">
        <table>
            <thead><tr><th>Especialidad</th><th>Total de matriculados</th></tr></thead>
            <tbody>
            <?php foreach ($porEspecialidad as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['nombre']) ?></td>
                    <td><?= $r['total'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="tabla-panel">
    <h2>Estudiantes por turno</h2>
    <div class="tabla-contenedor">
        <table>
            <thead><tr><th>Turno</th><th>Total de matriculados</th></tr></thead>
            <tbody>
            <?php foreach ($porTurno as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['nombre_turno']) ?></td>
                    <td><?= $r['total'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="tabla-panel">
    <h2>Estudiantes de programas de dos años</h2>
    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr><th>Especialidad</th><th>Año de estudios</th><th>Total</th></tr>
            </thead>
            <tbody>
            <?php foreach ($porAnio as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['nombre']) ?></td>
                    <td><?= $r['anio_estudio'] == 1 ? 'Primer año' : 'Segundo año' ?></td>
                    <td><?= $r['total'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

</main>
</body>
</html>
