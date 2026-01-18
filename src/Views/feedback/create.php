<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deixe seu Feedback - Restaurante</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h1>Deixe seu Feedback</h1>
            <p>Sua opinião é muito importante para nós!</p>
            <form action="index.php?action=feedback-store" method="POST">
                <div class="mb-3">
                    <label for="nome" class="form-label">Seu Nome (Opcional)</label>
                    <input type="text" class="form-control" id="nome" name="nome" placeholder="Deixe em branco para um feedback anônimo">
                </div>
                <div class="mb-3">
                    <label for="mensagem" class="form-label">Sua Mensagem</label>
                    <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Enviar Feedback</button>
            </form>
        </div>
    </div>
</div>
<script src="vendor/twbs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>