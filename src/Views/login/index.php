<?php require_once __DIR__ . '/../templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <h1 class="text-center">Login do Sistema</h1>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger" role="alert">
                Email ou senha inválidos.
            </div>
        <?php endif; ?>

        <form action="index.php?action=login-auth" method="POST">
            
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_COOKIE['lembrar_email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="lembrar" name="lembrar">
                <label class="form-check-label" for="lembrar">Lembrar email</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>