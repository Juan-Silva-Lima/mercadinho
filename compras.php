<?php
require __DIR__ . '/negocio.php';
require __DIR__ . '/produtos.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Compras - <?= $nomeNegocio ?></title>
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
          <a class="nav-link active" href="compras.php" aria-current="page">Compras</a>
          <a class="nav-link" href="carrinho.php">Carrinho</a>
          <a class="nav-link" href="cadastro.php">Cadastre-se</a>
          <a class="nav-link" href="avaliar.php">Avaliar</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <section class="mb-4">
      <h1>Compras</h1>
      <p class="lead">Escolha os produtos que deseja comprar.</p>
    </section>

    <?php foreach ($categorias as $nomeCategoria => $produtos): ?>
      <section class="mb-4">
        <h2><?= $nomeCategoria ?></h2>
        <div class="row g-3">
          <?php foreach ($produtos as $produto): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card h-100">
                <img src="<?= $produto['imagem'] ?>" class="card-img-top product-img"
                     alt="<?= $produto['nome'] ?>" loading="lazy"
                     onerror="this.onerror=null;this.src='<?= $produto['imagemLocal'] ?>';">
                <div class="card-body">
                  <h3 class="h5 card-title"><?= $produto['nome'] ?></h3>
                  <p class="card-text"><?= $produto['descricao'] ?><br><strong class="text-success"><?= $produto['preco'] ?></strong></p>
                  <?php if ($produto['disponivel']): ?>
                    <span class="badge text-bg-success">Em estoque</span>
                    <form action="carrinho.php" method="post" class="mt-2">
                      <input type="hidden" name="produto" value="<?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>">
                      <button class="btn btn-primary" name="acao" value="adicionar">Adicionar</button>
                    </form>
                  <?php else: ?>
                    <span class="badge text-bg-danger">Esgotado</span>
                    <button class="btn btn-primary" type="button" disabled>Adicionar</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </main>

  <footer class="bg-light py-3 text-center">
    <small><?= $nomeNegocio ?> &middot; <?= $contato ?></small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
