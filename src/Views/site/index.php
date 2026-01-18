<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo ao Santa Brasa
    </title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" xintegrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php?action=home">SANTA BRASA</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=cardapio-publico">Cardápio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=cliente-login">Login / Registo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=feedback-create">Deixe sua Avaliação</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section text-white text-center">
        <div class="container">
            <h1 class="display-3">Sabor e Tradição em Cada Prato</h1>
            <p class="lead my-4"></p>
            <a href="index.php?action=reserva-create" class="btn btn-gold btn-lg">Fazer uma Reserva</a>
        </div>
    </header>

    <!-- Action Cards Section -->
    <section class="action-cards py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100 text-center text-white action-card-cliente">
                        <div class="card-body d-flex flex-column">
                             <i class="fa-solid fa-user fa-3x mb-3"></i>
                            <h2 class="card-title">Sou Cliente</h2>
                            <p class="card-text">Acessar à sua conta para ver as suas reservas ou registe-se para começar.</p>
                            <div class="mt-auto">
                                <a href="index.php?action=cliente-login" class="btn btn-light btn-lg w-100">Entrar ou Registar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 text-center text-white-50 action-card-admin">
                         <div class="card-body d-flex flex-column">
                            <i class="fa-solid fa-shield-halved fa-3x mb-3"></i>
                            <h2 class="card-title">Sou Administrador</h2>
                            <p class="card-text">Acesse o painel de controlo para gerir o sistema do restaurante.</p>
                            <div class="mt-auto">
                               <a href="index.php?action=login-index" class="btn btn-outline-light btn-lg w-100">Aceder ao Painel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-white-50 text-center py-4" style="background-color: #2c3e50;">
        <p>&copy; 2025 SANTA BRASA. Todos os direitos reservados.</p>
    </footer>
</body>
</html>

