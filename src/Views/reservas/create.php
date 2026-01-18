<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fazer Reserva - Restaurante</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Fazer Reserva</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="index.php?action=cliente-dashboard">Voltar para Minha Conta</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h1>Escolha sua Mesa e Horário</h1>
            <form action="index.php?action=reserva-store" method="POST">
                <div class="mb-3">
                    <label for="id_mesa" class="form-label">Mesas Disponíveis</label>
                    <select class="form-select" id="id_mesa" name="id_mesa" required>
                        <option value="">Selecione uma mesa...</option>
                        <?php foreach ($mesasDisponiveis as $mesa): ?>
                            <option value="<?= $mesa->id ?>">
                                Mesa #<?= htmlspecialchars($mesa->numero) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="data_reserva" class="form-label">Data da Reserva</label>
                    <input type="date" class="form-control" id="data_reserva" name="data_reserva" required>
                </div>
                <div class="mb-3">
                    <label for="hora_reserva" class="form-label">Hora da Reserva</label>
                    <input type="time" class="form-control" id="hora_reserva" name="hora_reserva" required>
                </div>
                <div class="mb-3">
                    <label for="observacoes" class="form-label">Observações (Opcional)</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100">Confirmar Reserva</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>