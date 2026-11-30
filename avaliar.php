<?php
require __DIR__ . '/negocio.php';
require __DIR__ . '/formularios.php';

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$nome = campoEnviado('nome');
$email = campoEnviado('email');
$avaliacao = campoEnviado('avaliacao');
$comentario = campoEnviado('comentario');
$opcoes = ['otimo' => 'Ótimo', 'bom' => 'Bom', 'regular' => 'Regular', 'ruim' => 'Ruim'];

$nomeValido = campoPreenchido($nome);
$avaliacaoValida = array_key_exists($avaliacao, $opcoes);
$comentarioValido = campoPreenchido($comentario);
$emailValido = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
$valido = $emailValido && $nomeValido && $avaliacaoValida && $comentarioValido;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Avaliar - <?= $nomeNegocio ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="index.php"><?= $nomeNegocio ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
              aria-expanded="false" aria-label="Abrir menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuPrincipal">
        <div class="navbar-nav ms-auto">
          <a class="nav-link" href="index.php">Início</a>
          <a class="nav-link" href="compras.php">Compras</a>
          <a class="nav-link" href="carrinho.php">Carrinho</a>
          <a class="nav-link" href="cadastro.php">Cadastre-se</a>
          <a class="nav-link active" href="avaliar.php" aria-current="page">Avaliar</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <section class="mb-4">
      <h1>Avalie nosso atendimento</h1>
      <p class="lead">Conte para nós o que achou da sua compra.</p>
    </section>

    <div class="row">
      <div class="col-12 col-md-8">
        <form id="formAvaliar" action="avaliar.php" method="post" novalidate>
          <div class="mb-3">
            <label class="form-label" for="nome">Seu nome</label>
            <input type="text" id="nome" name="nome"
                   class="form-control<?= estadoCampo($enviado, $nomeValido) ?>" value="<?= escaparCampo($nome) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">E-mail para contato</label>
            <input type="email" id="email" name="email"
                   class="form-control<?= estadoCampo($enviado, $emailValido) ?>" value="<?= escaparCampo($email) ?>" required>
          </div>

          <fieldset class="mb-3">
            <legend class="form-label fs-6">Como você avalia nosso atendimento?</legend>
            <?php foreach ($opcoes as $valor => $rotulo): ?>
              <div class="form-check">
                <input class="form-check-input<?= estadoCampo($enviado, $avaliacaoValida) ?>" type="radio" name="avaliacao" id="<?= $valor ?>" value="<?= $valor ?>" <?= $avaliacao === $valor ? 'checked' : '' ?> required>
                <label class="form-check-label" for="<?= $valor ?>"><?= $rotulo ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>

          <div class="mb-3">
            <label class="form-label" for="comentario">Comentário</label>
            <textarea id="comentario" name="comentario" class="form-control<?= estadoCampo($enviado, $comentarioValido) ?>" rows="4" placeholder="Escreva seu comentário" required><?= escaparCampo($comentario) ?></textarea>
          </div>

          <button class="btn btn-primary" type="submit">Enviar avaliação</button>
        </form>

        <div id="mensagemAvaliacao" class="mt-3 <?= $valido ? 'text-success' : 'text-danger' ?>" role="status" aria-live="polite">
            <?php if ($enviado): ?>
              <?php if ($valido): ?>
                <p>Avaliação validada com sucesso!</p>
                <ul class="text-body">
                  <li>Nome: <?= escaparCampo($nome) ?></li>
                  <li>E-mail: <?= escaparCampo($email) ?></li>
                  <li>Avaliação: <?= $opcoes[$avaliacao] ?></li>
                  <li>Comentário: <?= escaparCampo($comentario) ?></li>
                </ul>
              <?php else: ?>
                <p>Preencha seu nome e e-mail, selecione uma avaliação e escreva um comentário.</p>
              <?php endif; ?>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-light py-3 text-center">
    <small><?= $nomeNegocio ?> &middot; <?= $contato ?></small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
