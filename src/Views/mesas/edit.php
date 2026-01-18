<?php require_once __DIR__ . '/../templates/header.php'; ?>

<h1>Editar Mesa</h1>

<form action="index.php?action=mesa-update&id=<?= $mesa->id ?>" method="POST">
    <div class="mb-3">
        <label for="numero" class="form-label">Número da Mesa</label>
        <input type="number" class="form-control" id="numero" name="numero" value="<?= htmlspecialchars($mesa->numero) ?>" required>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="livre" <?= $mesa->status == 'livre' ? 'selected' : '' ?>>Livre</option>
            <option value="ocupada" <?= $mesa->status == 'ocupada' ? 'selected' : '' ?>>Ocupada</option>
            <option value="reservada" <?= $mesa->status == 'reservada' ? 'selected' : '' ?>>Reservada</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Atualizar</button>
    <a href="index.php?action=mesa-index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>