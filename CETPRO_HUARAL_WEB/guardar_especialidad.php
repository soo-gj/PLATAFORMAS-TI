
<?php
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: especialidades.php");
    exit;
}

$id = (int)($_POST['id_especialidad'] ?? 0);
$idDocente = $_POST['id_docente'] ?? '';
$descripcion = trim($_POST['descripcion'] ?? '');

if ($id <= 0) die("Especialidad no válida.");

$idDocente = $idDocente === '' ? null : (int)$idDocente;

$stmt = $conexion->prepare("
    UPDATE especialidades
    SET id_docente=?, descripcion=?
    WHERE id_especialidad=?
");

$stmt->execute([$idDocente, $descripcion ?: null, $id]);

header("Location: especialidades.php?mensaje=actualizado");
exit;
?>
