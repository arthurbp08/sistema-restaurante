<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta - Restaurante</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Área do Cliente</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <span class="navbar-text me-3">
                    Olá, <?= htmlspecialchars($_SESSION['cliente_nome']) ?>!
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?action=cliente-logout">Sair</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Minhas Reservas</h1>
        <a href="index.php?action=reserva-create" class="btn btn-primary btn-lg">Fazer Nova Reserva</a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Mesa</th>
                <th>Data</th>
                <th>Hora</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservasDoCliente)): ?>
                <tr>
                    <td colspan="5" class="text-center">Você ainda não tem nenhuma reserva.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($reservasDoCliente as $reserva): ?>
                <tr>
                    <td>Mesa #<?= htmlspecialchars($reserva->numero_mesa) ?></td>
                    <td><?= date('d/m/Y', strtotime($reserva->data_reserva)) ?></td>
                    <td><?= date('H:i', strtotime($reserva->hora_reserva)) ?></td>
                    <td><span class="badge bg-success"><?= ucfirst(htmlspecialchars($reserva->status)) ?></span></td>
                    <td>
                        <a href="index.php?action=reserva-cancel&id=<?= $reserva->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem a certeza que deseja cancelar esta reserva?')">Cancelar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

