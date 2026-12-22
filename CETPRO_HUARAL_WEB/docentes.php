
<?php
require_once "conexion.php";

$docentes = $conexion->query("
    SELECT d.*,
    COUNT(e.id_especialidad) AS especialidades_asignadas
    FROM docentes d
    LEFT JOIN especialidades e
    ON d.id_docente=e.id_docente
    GROUP BY d.id_docente
    ORDER BY d.id_docente DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Docentes | CETPRO Huaral</title>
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
    <a href="docentes.php" class="activo">♧ Docentes</a>
    <a href="reportes.php">▥ Reportes</a>
</div>

<main class="contenido">
<header class="topbar">
    <div>
        <h2>Gestión de docentes</h2>
        <p>Registro de maestros responsables</p>
    </div>
</header>

<section class="formulario-panel">
    <h2>Registrar docente</h2>
    <form action="guardar_docente.php" method="POST" class="formulario">

        <div class="campo">
            <label>Nombres</label>
            <input name="nombres" required>
        </div>

        <div class="campo">
            <label>Apellidos</label>
            <input name="apellidos" required>
        </div>

        <div class="campo">
            <label>DNI</label>
            <input name="dni" maxlength="8" pattern="[0-9]{8}">
        </div>

        <div class="campo">
            <label>Teléfono</label>
            <input name="telefono">
        </div>

        <div class="campo completo">
            <label>Correo electrónico</label>
            <input type="email" name="correo">
        </div>

        <div class="campo completo">
            <button class="boton-principal">+ Registrar docente</button>
        </div>
    </form>
</section>

<section class="tabla-panel">
    <h2>Docentes registrados</h2>
    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombres y apellidos</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Especialidades asignadas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($docentes as $d): ?>
                <tr>
                    <td><?= $d['id_docente'] ?></td>
                    <td><?= htmlspecialchars($d['nombres'].' '.$d['apellidos']) ?></td>
                    <td><?= htmlspecialchars($d['dni'] ?? '') ?></td>
                    <td><?= htmlspecialchars($d['telefono'] ?? '') ?></td>
                    <td><?= htmlspecialchars($d['correo'] ?? '') ?></td>
                    <td><?= $d['especialidades_asignadas'] ?></td>
                </tr>
                <?php endforeach; ?>

                <?php if (!$docentes): ?>
                <tr><td colspan="6">Todavía no hay docentes registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</main>
</body>
</html>
