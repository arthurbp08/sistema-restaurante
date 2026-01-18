<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Pedido da Mesa #<?= htmlspecialchars($mesa->numero) ?></h1>
    <h3>Status: <span class="badge bg-primary"><?= ucfirst(htmlspecialchars($pedido->status)) ?></span></h3>
</div>

<div class="row">
    <div class="col-md-8">
        <h2>Itens do Pedido</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qtd.</th>
                    <th>Preço Unit.</th>
                    <th>Subtotal</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($itensDoPedido as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item->nome_item) ?></td>
                        <td><?= htmlspecialchars($item->quantidade) ?></td>
                        <td>R$ <?= number_format($item->preco_unitario, 2, ',', '.') ?></td>
                        <td>R$ <?= number_format($item->quantidade * $item->preco_unitario, 2, ',', '.') ?></td>
                        <td>
                            <a href="index.php?action=pedido-removeItem&id_item=<?= $item->id ?>&id_mesa=<?= $mesa->id ?>" class="btn btn-danger btn-sm">Remover</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-end">
            <h4>Total: R$ <?= number_format($pedido->valor_total, 2, ',', '.') ?></h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Adicionar Item</h5>
                <form action="index.php?action=pedido-addItem" method="POST">
                    <input type="hidden" name="id_pedido" value="<?= $pedido->id ?>">
                    <input type="hidden" name="id_mesa" value="<?= $mesa->id ?>">

                    <div class="mb-3">
                        <label for="id_cardapio" class="form-label">Item do Cardápio</label>
                        <select name="id_cardapio" id="id_cardapio" class="form-select" required>
                            <option value="">Selecione um item...</option>
                            <?php foreach ($itensCardapio as $itemCardapio): ?>
                                <option value="<?= $itemCardapio->id ?>">
                                    <?= htmlspecialchars($itemCardapio->nome) ?> - R$ <?= number_format($itemCardapio->preco, 2, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quantidade" class="form-label">Quantidade</label>
                        <input type="number" name="quantidade" id="quantidade" class="form-control" value="1" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Adicionar</button>
                </form>
            </div>
        </div>

        <div class="d-grid gap-2 mt-3">
             <a href="index.php?action=pedido-finish&id_pedido=<?= $pedido->id ?>" class="btn btn-primary btn-lg" onclick="return confirm('Tem certeza que deseja finalizar este pedido?')">Finalizar Pedido</a>
        </div>
    </div>
</div>


<?php require_once __DIR__ . '/../templates/footer.php'; ?>