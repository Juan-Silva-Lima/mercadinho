<?php
require __DIR__ . '/negocio.php';
require __DIR__ . '/formularios.php';

$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$nome = campoEnviado('nome');
$telefone = campoEnviado('telefone');
$email = trim(campoEnviado('email'));
$senha = campoEnviado('senha');

$nomeValido = campoPreenchido($nome);
$telefoneValido = preg_match('/^\d{10,11}$/D', preg_replace('/\D/', '', $telefone)) === 1;
$emailValido = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
$senhaValida = campoPreenchido($senha) && preg_match('/^.{8}/us', $senha) === 1;
$valido = $nomeValido && $telefoneValido && $emailValido && $senhaValida;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastre-se - <?= $nomeNegocio ?></title>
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
          <a class="nav-link active" href="cadastro.php" aria-current="page">Cadastre-se</a>
          <a class="nav-link" href="avaliar.php">Avaliar</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <section class="mb-4">
      <h1>Cadastre-se</h1>
      <p class="lead">Cadastre-se no mercadinho para obter descontos.</p>
    </section>

    <div class="row">
      <div class="col-12 col-md-8">
        <form id="formCadastro" action="cadastro.php" method="post" novalidate>
          <div class="mb-3">
            <label class="form-label" for="nome">Nome</label>
            <input type="text" id="nome" name="nome"
                   class="form-control<?= estadoCampo($enviado, $nomeValido) ?>" value="<?= escaparCampo($nome) ?>" placeholder="Digite seu nome" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone"
                   class="form-control<?= estadoCampo($enviado, $telefoneValido) ?>" value="<?= escaparCampo($telefone) ?>" placeholder="(00) 00000-0000" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input type="email" id="email" name="email"
                   class="form-control<?= estadoCampo($enviado, $emailValido) ?>" value="<?= escaparCampo($email) ?>" placeholder="seuemail@email.com" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="senha">Senha</label>
            <input type="password" id="senha" name="senha"
                   class="form-control<?= estadoCampo($enviado, $senhaValida) ?>" minlength="8" required>
          </div>

          <button class="btn btn-primary" type="submit">Cadastrar</button>
        </form>

        <div id="mensagemCadastro" class="mt-2 <?= $valido ? 'text-success' : 'text-danger' ?>" role="status" aria-live="polite">
            <?php if ($enviado): ?>
              <?= $valido ? 'Cadastro validado com sucesso!' : 'Verifique os campos destacados. Preencha todos os campos corretamente. O telefone deve ter DDD e 10 ou 11 números, e a senha deve ter pelo menos 8 caracteres.' ?>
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
