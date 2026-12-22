
<?php
require_once "conexion.php";

$especialidades = $conexion->query("
    SELECT e.*, d.nombres, d.apellidos
    FROM especialidades e
    LEFT JOIN docentes d ON e.id_docente=d.id_docente
    ORDER BY e.duracion_anios, e.nombre
")->fetchAll(PDO::FETCH_ASSOC);

$docentes = $conexion->query(
    "SELECT * FROM docentes ORDER BY apellidos"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Especialidades | CETPRO Huaral</title>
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
    <a href="especialidades.php" class="activo">▤ Especialidades</a>
    <a href="docentes.php">♧ Docentes</a>
    <a href="reportes.php">▥ Reportes</a>
</div>

<main class="contenido">
<header class="topbar">
    <div>
        <h2>Especialidades técnicas</h2>
        <p>Programas de formación profesional</p>
    </div>
</header>

<section class="bienvenida bienvenida-pequena">
    <div>
        <span class="etiqueta">OFERTA FORMATIVA</span>
        <h1>Formación para el futuro</h1>
        <p>Consulta y administra los programas de formación del CETPRO Público Huaral.</p>
    </div>
</section>

<h2 class="seccion-titulo">Programas de 1 año</h2>
<section class="especialidades-grid">
<?php foreach ($especialidades as $e): ?>
    <?php if ($e['duracion_anios'] == 1): ?>
    <article class="especialidad-card">
        <span class="etiqueta">1 AÑO</span>
        <h3><?= htmlspecialchars($e['nombre']) ?></h3>
        <p>Otorga: <strong>Auxiliar Técnico</strong></p>
        <p class="docente-texto">
            Responsable:
            <?= htmlspecialchars(trim(($e['nombres'] ?? '').' '.($e['apellidos'] ?? '')) ?: 'Sin asignar') ?>
        </p>

        <form action="guardar_especialidad.php" method="POST">
            <input type="hidden" name="id_especialidad" value="<?= $e['id_especialidad'] ?>">
            <label>Asignar docente responsable</label>
            <select name="id_docente">
                <option value="">Sin asignar</option>
                <?php foreach ($docentes as $d): ?>
                <option value="<?= $d['id_docente'] ?>"
                    <?= $e['id_docente'] == $d['id_docente'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nombres'].' '.$d['apellidos']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <label>Descripción de la especialidad</label>
            <textarea name="descripcion" rows="3"><?= htmlspecialchars($e['descripcion'] ?? '') ?></textarea>
            <button class="boton-secundario">Guardar cambios</button>
        </form>
    </article>
    <?php endif; ?>
<?php endforeach; ?>
</section>

<h2 class="seccion-titulo">Programas de 2 años</h2>
<section class="especialidades-grid">
<?php foreach ($especialidades as $e): ?>
    <?php if ($e['duracion_anios'] == 2): ?>
    <article class="especialidad-card">
        <span class="etiqueta etiqueta-tecnica">2 AÑOS</span>
        <h3><?= htmlspecialchars($e['nombre']) ?></h3>
        <p>Otorga: <strong>Título Técnico</strong></p>
        <p class="docente-texto">
            Responsable:
            <?= htmlspecialchars(trim(($e['nombres'] ?? '').' '.($e['apellidos'] ?? '')) ?: 'Sin asignar') ?>
        </p>

        <form action="guardar_especialidad.php" method="POST">
            <input type="hidden" name="id_especialidad" value="<?= $e['id_especialidad'] ?>">
            <label>Asignar docente responsable</label>
            <select name="id_docente">
                <option value="">Sin asignar</option>
                <?php foreach ($docentes as $d): ?>
                <option value="<?= $d['id_docente'] ?>"
                    <?= $e['id_docente'] == $d['id_docente'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nombres'].' '.$d['apellidos']) ?>
                </option>
                <?php endforeach; ?>
            </select>
            <label>Descripción de la especialidad</label>
            <textarea name="descripcion" rows="3"><?= htmlspecialchars($e['descripcion'] ?? '') ?></textarea>
            <button class="boton-secundario">Guardar cambios</button>
        </form>
    </article>
    <?php endif; ?>
<?php endforeach; ?>
</section>

</main>
</body>
</html>
