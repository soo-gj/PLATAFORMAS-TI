
<?php
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: docentes.php");
    exit;
}

$nombres = trim($_POST['nombres'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$dni = trim($_POST['dni'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$correo = trim($_POST['correo'] ?? '');

if (!$nombres || !$apellidos) {
    die("Los nombres y apellidos son obligatorios.");
}

if ($dni !== '' && !preg_match('/^[0-9]{8}$/', $dni)) {
    die("El DNI debe contener 8 dígitos.");
}

try {
    $stmt = $conexion->prepare("
        INSERT INTO docentes
        (nombres,apellidos,dni,telefono,correo)
        VALUES (?,?,?,?,?)
    ");

    $stmt->execute([
        $nombres,
        $apellidos,
        $dni ?: null,
        $telefono ?: null,
        $correo ?: null
    ]);

    header("Location: docentes.php?mensaje=registrado");
    exit;

} catch (PDOException $e) {
    if ($e->getCode() == "23000") {
        die("El DNI ya está registrado.");
    }
    die("Error al guardar docente.");
}
?>
