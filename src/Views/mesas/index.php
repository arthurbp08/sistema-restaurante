<?php require_once __DIR__ . '/../templates/header.php'; ?>

<!-- Cabeçalho da Página -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gerir Mesas</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?action=mesa-create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Adicionar Nova Mesa
        </a>
    </div>
</div>

<!-- Tabela de Mesas -->
<div class="table-responsive">
    <!-- CORREÇÃO: Removida a classe 'table-dark' para corresponder ao tema claro -->
    <table class="table table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th>Número da Mesa</th>
                <th>Status</th>
                <th>Pedido</th>
                <th class="text-end">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mesas as $mesa): ?>
            <tr>
                <td>Mesa #<?= htmlspecialchars($mesa->numero) ?></td>
                <td>
                    <!-- O status colorido que já tínhamos feito -->
                    <span class="status-badge status-<?= htmlspecialchars($mesa->status) ?>">
                        <?= ucfirst(htmlspecialchars($mesa->status)) ?>
                    </span>
                </td>
                <td>
                    <a href="index.php?action=pedido-show&id_mesa=<?= $mesa->id ?>" class="btn btn-info btn-sm">
                        <i class="fa-solid fa-eye"></i> Ver Pedido
                    </a>
                </td>
                <td class="text-end">
                    <a href="index.php?action=mesa-edit&id=<?= $mesa->id ?>" class="btn btn-warning btn-sm" title="Editar Mesa">
                        <i class="fa-solid fa-pencil"></i>
                    </a>
                    <a href="index.php?action=mesa-delete&id=<?= $mesa->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem a certeza que deseja apagar esta mesa?')" title="Apagar Mesa">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
