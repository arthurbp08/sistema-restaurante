<?php require_once __DIR__ . '/../templates/header.php'; ?>

<h1>Adicionar Nova Mesa</h1>

<form action="index.php?action=mesa-store" method="POST">
    <div class="mb-3">
        <label for="numero" class="form-label">Número da Mesa</label>
        <input type="number" class="form-control" id="numero" name="numero" required>
    </div>
    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="livre">Livre</option>
            <option value="ocupada">Ocupada</option>
            <option value="reservada">Reservada</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="index.php?action=mesa-index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>