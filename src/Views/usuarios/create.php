<?php require_once __DIR__ . '/../templates/header.php'; ?>

<h1>Cadastrar Novo Administrador</h1>

<form action="index.php?action=usuario-store" method="POST">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" name="nome" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" class="form-control" id="senha" name="senha" required>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>