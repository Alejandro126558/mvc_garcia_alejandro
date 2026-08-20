<?php
require_once 'views/header.php';
?>

<h2 class="mb-3">Editar Mascota</h2>
<form action="index.php?controller=Mascota&action=actualizar" method="POST" class="bg-white p-4 shadow-sm rounded">
    <input type="hidden" name="id" value="<?= $mascotaSeleccionada->id ?? '' ?>">
    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text" name="nombre" value="<?= $mascotaSeleccionada->nombre ?? '' ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Especie:</label>
        <input type="text" name="especie" value="<?= $mascotaSeleccionada->especie ?? '' ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Raza:</label>
        <input type="text" name="raza" value="<?= $mascotaSeleccionada->raza ?? '' ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dueño:</label>
        <select name="dueno_id" class="form-select" required>
            <?php foreach(($duenos ?? []) as $dueno): ?>
                <option value="<?= $dueno->id ?>" <?= $dueno->id == ($mascotaSeleccionada->dueno_id ?? null) ? 'selected' : '' ?>>
                    <?= $dueno->nombre ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="index.php?controller=Mascota&action=index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once 'views/footer.php'; ?>