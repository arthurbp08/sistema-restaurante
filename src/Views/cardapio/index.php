<?php require_once __DIR__ . '/../templates/header.php'; ?>

<!-- Cabeçalho da Página -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gerir Cardápio</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?action=cardapio-create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Adicionar Novo Item
        </a>
    </div>
</div>

<!-- Tabela de Itens do Cardápio -->
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Categoria</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($itens as $item): ?>
            <tr>
                <!-- 
                    MUDANÇA AQUI: Adicionado ENT_QUOTES e 'UTF-8' como recomendado na página 13 dos slides.
                    Isso codifica aspas simples e duplas para proteção extra.
                -->
                <td><?= htmlspecialchars($item->nome, ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($item->descricao, ENT_QUOTES, 'UTF-8') ?></td>
                <td>R$ <?= number_format($item->preco, 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($item->categoria, ENT_QUOTES, 'UTF-8') ?></td>
                
                <td class="text-end">
                  
                    <a href="index.php?action=cardapio-edit&id=<?= htmlspecialchars($item->id, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning btn-sm" title="Editar Item">
                        <i class="fa-solid fa-pencil"></i>
                    </a>
                    
                    
                    <a href="index.php?action=cardapio-delete&id=<?= htmlspecialchars($item->id, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem a certeza que deseja apagar este item?')" title="Apagar Item">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>