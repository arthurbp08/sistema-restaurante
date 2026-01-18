<?php require_once __DIR__ . '/../templates/header.php'; ?>

<h1>Editar Item do Cardápio</h1>

<form action="index.php?action=cardapio-update&id=<?= $item->id ?>" method="POST">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Item</label>
        <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($item->nome) ?>" required>
    </div>
    <div class="mb-3">
        <label for="descricao" class="form-label">Descrição</label>
        <textarea class="form-control" id="descricao" name="descricao"><?= htmlspecialchars($item->descricao) ?></textarea>
    </div>
    <div class="mb-3">
        <label for="preco" class="form-label">Preço (ex: 25,50)</label>
        <input type="text" class="form-control" id="preco" name="preco" value="<?= number_format($item->preco, 2, ',', '.') ?>" required>
    </div>
    <div class="mb-3">
        <label for="categoria" class="form-label">Categoria</label>
        <input type="text" class="form-control" id="categoria" name="categoria" value="<?= htmlspecialchars($item->categoria) ?>">
    </div>
    <button type="submit" class="btn btn-success">Atualizar</button>
    <a href="index.php?action=cardapio-index" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>