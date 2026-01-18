<?php require_once __DIR__ . '/../templates/header.php'; ?>

<!-- Cabeçalho da Página -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<!-- Secção de Cartões de Estatísticas -->
<div class="row">
    <!-- Card de Itens do Cardápio -->
    <div class="col-md-4 mb-4">
        <div class="card text-white h-100" style="background-color: #3498db;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Itens no Cardápio</h5>
                        <h3 class="display-4"><?= $totalCardapio ?></h3>
                    </div>
                    <i class="fa-solid fa-utensils fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card de Mesas -->
    <div class="col-md-4 mb-4">
        <div class="card text-white h-100" style="background-color: #2ecc71;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Mesas Cadastradas</h5>
                        <h3 class="display-4"><?= $totalMesas ?></h3>
                    </div>
                    <i class="fa-solid fa-chair fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card de Feedbacks -->
    <div class="col-md-4 mb-4">
        <div class="card text-white h-100" style="background-color: #e67e22;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Feedbacks Recebidos</h5>
                        <h3 class="display-4"><?= $totalFeedbacks ?></h3>
                    </div>
                    <i class="fa-solid fa-star fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secção de Ações Rápidas -->
<div class="pt-3 pb-2 mb-3 border-bottom">
    <h2 class="h3">Ações Rápidas</h2>
</div>
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm quick-action-card">
            <div class="card-body text-center">
                <i class="fa-solid fa-plus fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Adicionar Item ao Cardápio</h5>
                <p class="card-text">Adicione um novo prato, bebida ou sobremesa ao seu cardápio.</p>
                <a href="index.php?action=cardapio-create" class="btn btn-primary">Adicionar Item</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm quick-action-card">
            <div class="card-body text-center">
                <i class="fa-solid fa-table-cells fa-3x text-success mb-3"></i>
                <h5 class="card-title">Adicionar Nova Mesa</h5>
                <p class="card-text">Registe uma nova mesa para aumentar a capacidade do seu restaurante.</p>
                <a href="index.php?action=mesa-create" class="btn btn-success">Adicionar Mesa</a>
            </div>
        </div>
    </div>
</div>


<?php require_once __DIR__ . '/../templates/footer.php'; ?>
