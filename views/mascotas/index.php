<?php
require_once 'views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Gestión de Mascotas</h2>
    <div>
        <a href="index.php" class="btn btn-secondary me-2">Menú Principal</a>
        <a href="index.php?controller=Mascota&action=crear" class="btn btn-primary">Añadir Mascota</a>
    </div>
</div>

<table class="table table-bordered table-striped bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Mascota</th>
            <th>Especie</th>
            <th>Raza</th>
            <th>Dueño</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach(($mascotas ?? []) as $mascota): ?>
            <tr>
                <td><?= $mascota->id ?></td>
                <td><?= $mascota->nombre ?></td>
                <td><?= $mascota->especie ?></td>
                <td><?= $mascota->raza ?></td>
                <td><?= $mascota->nombre_dueno ?></td>
                <td>
                    <a href="index.php?controller=Mascota&action=editar&id=<?= $mascota->id ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="index.php?controller=Mascota&action=eliminar&id=<?= $mascota->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'views/footer.php'; ?>