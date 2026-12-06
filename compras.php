<?php
require __DIR__ . '/negocio.php';
require __DIR__ . '/produtos.php';
require __DIR__ . '/formularios.php';

$busca = textoQuery('busca');
$categoria = textoQuery('categoria');
$categorias = [];
$opcoes = [];
$erroBanco = false;
try {
    $pdo = conectar();
    $opcoes = $pdo->query('SELECT DISTINCT categoria FROM produtos ORDER BY categoria')->fetchAll(PDO::FETCH_COLUMN);
    foreach (listarProdutos($pdo, $busca, $categoria) as $produto) {
        $categorias[$produto['categoria']][] = $produto;
    }
} catch (PDOException $excecao) {
    error_log($excecao->getMessage());
    http_response_code(503);
    $erroBanco = true;
}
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

    <?php if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)): ?>
      <a class="btn btn-outline-primary mb-3" href="gerenciar-produtos.php">Gerenciar produtos</a>
    <?php endif; ?>
    <?php if ($erroBanco): ?>
      <p class="alert alert-danger">Catálogo indisponível. Inicie o MySQL e importe mercadinho.sql.</p>
    <?php else: ?>
      <form method="get" action="compras.php" class="row g-2 align-items-end mb-4">
        <label class="col-sm-5">Buscar por nome
          <input class="form-control" name="busca" value="<?= escaparCampo($busca) ?>">
        </label>
        <label class="col-sm-4">Categoria
          <select class="form-select" name="categoria">
            <option value="">Todas</option>
            <?php foreach ($opcoes as $opcao): ?>
              <option value="<?= escaparCampo($opcao) ?>" <?= $categoria === $opcao ? 'selected' : '' ?>><?= escaparCampo($opcao) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <div class="col-auto">
          <button class="btn btn-primary">Filtrar</button>
          <a class="btn btn-outline-secondary" href="compras.php">Limpar</a>
        </div>
      </form>
      <?php if ($categorias === []): ?>
        <p class="alert alert-info">Nenhum produto encontrado.</p>
      <?php endif; ?>
    <?php endif; ?>

    <?php foreach ($categorias as $nomeCategoria => $produtos): ?>
      <section class="mb-4">
        <h2><?= escaparCampo($nomeCategoria) ?></h2>
        <div class="row g-3">
          <?php foreach ($produtos as $produto): ?>
            <div class="col-12 col-md-6 col-lg-4">
              <div class="card h-100">
                <?php if ($produto['imagem'] !== '' || $produto['imagem_local'] !== ''): ?>
                  <img src="<?= escaparCampo($produto['imagem'] ?: $produto['imagem_local']) ?>"
                       class="card-img-top product-img" alt="<?= escaparCampo($produto['nome']) ?>" loading="lazy"
                       <?php if ($produto['imagem_local'] !== ''): ?>
                         data-imagem-local="<?= escaparCampo($produto['imagem_local']) ?>"
                         onerror="this.onerror=null;this.src=this.dataset.imagemLocal;"
                       <?php endif; ?>>
                <?php endif; ?>
                <div class="card-body">
                  <h3 class="h5 card-title"><?= escaparCampo($produto['nome']) ?></h3>
                  <p class="card-text"><?= escaparCampo($produto['descricao']) ?><br><strong class="text-success"><?= precoFormatado($produto['preco']) ?></strong></p>
                  <?php if ($produto['disponivel']): ?>
                    <span class="badge text-bg-success">Em estoque</span>
                    <form action="carrinho.php" method="post" class="mt-2">
                      <input type="hidden" name="produto" value="<?= (int) $produto['id'] ?>">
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
