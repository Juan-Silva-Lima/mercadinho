<?php
session_start();
require __DIR__ . '/negocio.php';
require __DIR__ . '/produtos.php';
require __DIR__ . '/formularios.php';

$catalogo = [];
foreach ($categorias as $produtos) {
    foreach ($produtos as $produto) {
        $catalogo[$produto['nome']] = $produto;
    }
}

$carrinho = $_SESSION['carrinhoMercadinho'] ?? [];
$total = 0;
foreach ($carrinho as $nome => $quantidade) {
    $preco = str_replace(['R$ ', '.', ','], ['', '', '.'], $catalogo[$nome]['preco']);
    $total += (float) $preco * $quantidade;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = campoEnviado('acao');
    $nome = campoEnviado('produto');
    $quantidade = filter_var(campoEnviado('quantidade'), FILTER_VALIDATE_INT);

    if ($acao === 'limpar') {
        $carrinho = [];
    } elseif ($acao === 'finalizar') {
        if ($carrinho === []) {
            $_SESSION['mensagemCarrinho'] = 'Adicione um produto antes de finalizar.';
        } else {
            $_SESSION['mensagemCarrinho'] = 'Compra simulada. Total: R$ ' . number_format($total, 2, ',', '.');
            $carrinho = [];
        }
    } elseif ($acao === 'adicionar' && isset($catalogo[$nome]) && $catalogo[$nome]['disponivel']) {
        $carrinho[$nome] = ($carrinho[$nome] ?? 0) + 1;
    } elseif ($acao === 'remover' && isset($carrinho[$nome])) {
        unset($carrinho[$nome]);
    } elseif ($acao === 'atualizar' && isset($carrinho[$nome])) {
        if ($quantidade === false || $quantidade < 1) {
            $_SESSION['mensagemCarrinho'] = 'Informe uma quantidade inteira maior que zero.';
        } else {
            $carrinho[$nome] = $quantidade;
        }
    }

    $_SESSION['carrinhoMercadinho'] = $carrinho;
    header('Location: carrinho.php', true, 303);
    exit;
}

$mensagem = $_SESSION['mensagemCarrinho'] ?? '';
unset($_SESSION['mensagemCarrinho']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Carrinho - <?= $nomeNegocio ?></title>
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
          <a class="nav-link active" href="carrinho.php" aria-current="page">Carrinho</a>
          <a class="nav-link" href="cadastro.php">Cadastre-se</a>
          <a class="nav-link" href="avaliar.php">Avaliar</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <section class="mb-4">
      <h1>Meu carrinho</h1>
      <p class="lead">Confira os produtos que você adicionou.</p>
    </section>

    <?php if ($carrinho === []): ?>
      <p class="alert alert-info">Seu carrinho está vazio.</p>
    <?php endif; ?>

    <div class="row g-3">
      <?php foreach ($carrinho as $nome => $quantidade): ?>
        <?php
        $produto = $catalogo[$nome];
        $preco = str_replace(['R$ ', '.', ','], ['', '', '.'], $produto['preco']);
        $subtotal = (float) $preco * $quantidade;
        ?>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h2 class="h5 card-title"><?= escaparCampo($nome) ?></h2>
              <p><?= escaparCampo($produto['descricao']) ?></p>
              <p>Preço unitário: <?= escaparCampo($produto['preco']) ?></p>
              <form action="carrinho.php" method="post" novalidate>
                <input type="hidden" name="produto" value="<?= escaparCampo($nome) ?>">
                <label class="form-label">
                  Quantidade
                  <input class="form-control" name="quantidade" type="number" min="1" value="<?= $quantidade ?>">
                </label>
                <p>Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?></p>
                <button class="btn btn-primary" name="acao" value="atualizar">Atualizar</button>
                <button class="btn btn-outline-danger" name="acao" value="remover">Remover</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card mt-4">
      <div class="card-body">
        <h2 class="h4">Total: R$ <?= number_format($total, 2, ',', '.') ?></h2>
        <form action="carrinho.php" method="post">
          <button class="btn btn-outline-danger" name="acao" value="limpar">Limpar carrinho</button>
          <a href="compras.php" class="btn btn-outline-success">Continuar comprando</a>
          <button class="btn btn-success" name="acao" value="finalizar">Finalizar compra</button>
        </form>
        <?php if ($mensagem !== ''): ?>
          <p class="mt-3 mb-0" role="status"><?= escaparCampo($mensagem) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="bg-light py-3 text-center">
    <small><?= $nomeNegocio ?> &middot; <?= $contato ?></small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
