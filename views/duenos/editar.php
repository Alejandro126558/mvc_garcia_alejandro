<?php
require_once 'views/header.php';
?>

<h2 class="mb-3">Editar Dueño</h2>
<form action="index.php?controller=Dueno&action=actualizar" method="POST" class="bg-white p-4 shadow-sm rounded">
    <input type="hidden" name="id" value="<?= $duenoSeleccionado->id ?? '' ?>">
    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text" name="nombre" value="<?= $duenoSeleccionado->nombre ?? '' ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Teléfono:</label>
        <input type="text" name="telefono" value="<?= $duenoSeleccionado->telefono ?? '' ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email:</label>
        <input type="email" name="email" value="<?= $duenoSeleccionado->email ?? '' ?>" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="index.php?controller=Dueno&action=index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once 'views/footer.php'; ?>