<?php
require_once 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Gestión de Dueños</h2>
    <div>
        <a href="index.php" class="btn btn-secondary me-2">Menú Principal</a>
        <a href="index.php?controller=Dueno&action=crear" class="btn btn-primary">Añadir Dueño</a>
    </div>
</div>

<table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach(($duenos ?? []) as $dueno): ?>
            <tr>
                <td><?= $dueno->id ?></td>
                <td><?= $dueno->nombre ?></td>
                <td><?= $dueno->telefono ?></td>
                <td><?= $dueno->email ?></td>
                <td>
                    <a href="index.php?controller=Dueno&action=editar&id=<?= $dueno->id ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?controller=Dueno&action=eliminar&id=<?= $dueno->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'views/footer.php'; ?>