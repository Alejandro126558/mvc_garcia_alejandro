<?php
require_once 'views/header.php';
?>

<h2 class="mb-3">Registrar Mascota</h2>
<form action="index.php?controller=Mascota&action=guardar" method="POST" class="bg-white p-4 shadow-sm rounded">
    <div class="mb-3">
        <label class="form-label">Nombre:</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Especie:</label>
        <input type="text" name="especie" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Raza:</label>
        <input type="text" name="raza" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Dueño:</label>
        <select name="dueno_id" class="form-select" required>
            <option value="">Seleccione un dueño</option>
            <?php foreach(($duenos ?? []) as $dueno): ?>
                <option value="<?= $dueno->id ?>"><?= $dueno->nombre ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="index.php?controller=Mascota&action=index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once 'views/footer.php'; ?>