<?php
require __DIR__ . '/negocio.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $nomeNegocio ?></title>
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
          <a class="nav-link active" href="index.php" aria-current="page">Início</a>
          <a class="nav-link" href="compras.php">Compras</a>
          <a class="nav-link" href="carrinho.php">Carrinho</a>
          <a class="nav-link" href="cadastro.php">Cadastre-se</a>
          <a class="nav-link" href="avaliar.php">Avaliar</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <section class="mb-4">
      <h1><?= $nomeNegocio ?></h1>
      <p class="lead"><?= $slogan ?></p>
    </section>

    <section class="mb-4" id="servicos">
      <h2>Serviços</h2>
      <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h3 class="h5 card-title">Compras</h3>
              <p class="card-text">Escolha os produtos que deseja comprar.</p>
              <a class="btn btn-primary" href="compras.php">Comprar</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h3 class="h5 card-title">Cadastro</h3>
              <p class="card-text">Cadastre-se para obter descontos.</p>
              <a class="btn btn-primary" href="cadastro.php">Cadastrar</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <div class="card-body">
              <h3 class="h5 card-title">Avaliação</h3>
              <p class="card-text">Conte como foi sua compra.</p>
              <a class="btn btn-primary" href="avaliar.php">Avaliar</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="mb-4" id="horarios">
      <h2>Horários de funcionamento</h2>
      <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">Dias</th>
            <th scope="col">Horários</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Segunda a sexta</td>
            <td>De 8h às 20h</td>
          </tr>
          <tr>
            <td>Sábado e feriados</td>
            <td>De 8h às 13h</td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="bg-light py-3 text-center">
    <small><?= $nomeNegocio ?> &middot; <?= $contato ?></small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
