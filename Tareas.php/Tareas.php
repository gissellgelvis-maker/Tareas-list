<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['nombre'])) {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

        if (empty($nombre)) {
            $error = "El nombre de la tarea es obligatorio";
        } else {
            $_SESSION['tareas'][] = $nombre;
        }
    }

    if (isset($_POST['cerrar'])) {
        session_destroy();
        header('Location: index.html');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tareas</title>
</head>
<body>

<?php if (isset($error)): ?>
    <p><?= "$error" ?></p>
<?php endif; ?>

<?php if (!empty($_SESSION['tareas'])): ?>
    <h4>Lista de tareas:</h4>
    <ul>
        <?php foreach ($_SESSION['tareas'] as $tarea): ?>
            <li><?= "$tarea" ?></li>
        <?php endforeach; ?>
    </ul>

    <form method="POST">
        <button type="submit" name="cerrar">Cerrar sesión</button>
    </form>
<?php endif; ?>

<a href="index.html">Agregar otra tarea</a>

</body>
</html>
