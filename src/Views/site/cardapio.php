<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosso Cardápio - Restaurante</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
    <div class="container">
        <a class="navbar-brand" href="index.php?action=home">Nosso Restaurante</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?action=cliente-login">Login</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="index.php?action=cliente-create">Registe-se</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="display-5">Nosso Cardápio</h1>
        <p class="lead">Descubra os sabores que preparamos para si.</p>
    </div>

    <!-- Itera sobre cada CATEGORIA -->
    <?php foreach ($itensPorCategoria as $categoria => $itens): ?>
        <div class="menu-category mb-5">
            <h2 class="menu-category-title"><?= htmlspecialchars($categoria) ?></h2>
            <div class="row">
                <!-- Itera sobre cada ITEM dentro da categoria -->
                <?php foreach ($itens as $item): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card menu-item-card h-100">
                            <div class="card-body">
                                <h5 class="card-title d-flex justify-content-between">
                                    <span><?= htmlspecialchars($item->nome) ?></span>
                                    <span class="text-primary fw-bold">R$ <?= number_format($item->preco, 2, ',', '.') ?></span>
                                </h5>
                                <p class="card-text text-muted"><?= htmlspecialchars($item->descricao) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<footer class="text-center py-4 mt-5 bg-light">
    <p>&copy; 2025 Nosso Restaurante. Todos os direitos reservados.</p>
</footer>
</body>
</html>

