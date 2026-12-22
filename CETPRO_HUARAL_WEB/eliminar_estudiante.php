
<?php
require_once "conexion.php";

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: estudiantes.php");
    exit;
}

try {
    $conexion->beginTransaction();

    $stmt = $conexion->prepare(
        "DELETE FROM matriculas WHERE id_estudiante=?"
    );
    $stmt->execute([$id]);

    $stmt = $conexion->prepare(
        "DELETE FROM estudiantes WHERE id_estudiante=?"
    );
    $stmt->execute([$id]);

    $conexion->commit();

    header("Location: estudiantes.php?mensaje=eliminado");
    exit;

} catch (PDOException $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    die("No se pudo eliminar el registro.");
}
?>
