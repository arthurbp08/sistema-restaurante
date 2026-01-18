<?php require_once __DIR__ . '/../templates/header.php'; ?>

<!-- Cabeçalho da Página -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Feedbacks Recebidos</h1>
</div>

<?php if (empty($feedbacks)): ?>
    <div class="alert alert-info" role="alert">
        Ainda não há nenhum feedback para mostrar.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($feedbacks as $feedback): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa-solid fa-user-circle me-2"></i>
                            <strong><?= htmlspecialchars($feedback->nome ?? 'Anônimo') ?></strong>
                        </div>
                        <span class="text-muted small"><?= date('d/m/Y H:i', strtotime($feedback->data_envio)) ?></span>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <?= nl2br(htmlspecialchars($feedback->mensagem)) ?>
                        </p>
                    </div>
                    <div class="card-footer text-end bg-light">
                        <a href="index.php?action=feedback-delete&id=<?= $feedback->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem a certeza que deseja apagar este feedback?')" title="Apagar Feedback">
                            <i class="fa-solid fa-trash"></i> Apagar
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>


<?php require_once __DIR__ . '/../templates/footer.php'; ?>