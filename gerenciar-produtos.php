<?php
session_start();
require __DIR__ . '/produtos.php';
require __DIR__ . '/formularios.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('O gerenciamento de produtos está disponível no computador que executa o site.');
}

$_SESSION['tokenProdutos'] ??= bin2hex(random_bytes(32));
$token = $_SESSION['tokenProdutos'];
$mensagem = $_SESSION['mensagemProdutos'] ?? '';
unset($_SESSION['mensagemProdutos']);

$produto = [
    'nome' => '', 'categoria' => '', 'descricao' => '', 'preco' => '',
    'imagem' => '', 'disponivel' => true,
];
$enviado = $_SERVER['REQUEST_METHOD'] === 'POST';
$acao = $enviado ? campoEnviado('acao') : textoQuery('acao');
$id = filter_var($enviado ? campoEnviado('id') : textoQuery('id'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
$erro = '';
$lista = [];
$paginaDisponivel = true;

try {
    $pdo = conectar();

    if ($enviado && !hash_equals($token, campoEnviado('token'))) {
        http_response_code(403);
        exit('Formulário expirado. Abra a página novamente.');
    }

    if ($acao === 'editar' || $acao === 'excluir') {
        $consulta = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
        $consulta->execute([$id ?: 0]);
        $registro = $consulta->fetch();

        if (!$registro) {
            http_response_code(404);
            $erro = 'Produto não encontrado.';
            $acao = '';
        } else {
            $produto = $registro;
        }
    }

    if ($enviado && $acao === 'excluir') {
        $consulta = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
        $consulta->execute([$id]);
        $_SESSION['mensagemProdutos'] = $consulta->rowCount()
            ? 'Produto excluído.'
            : 'Produto não encontrado.';
        header('Location: gerenciar-produtos.php', true, 303);
        exit;
    }

    if ($enviado && ($acao === 'cadastrar' || $acao === 'editar')) {
        foreach (['nome', 'categoria', 'descricao', 'preco', 'imagem'] as $campo) {
            $produto[$campo] = trim(campoEnviado($campo));
        }
        $produto['disponivel'] = campoEnviado('disponivel') === '1';
        $preco = str_replace(',', '.', $produto['preco']);

        $camposValidos = true;
        foreach (['nome' => 120, 'categoria' => 80, 'descricao' => 500] as $campo => $limite) {
            $camposValidos = $camposValidos
                && campoPreenchido($produto[$campo])
                && preg_match('/^.{1,' . $limite . '}$/usD', $produto[$campo]) === 1;
        }

        $imagem = $produto['imagem'];
        $imagemValida = $imagem === '' || (
            strlen($imagem) <= 500
            && filter_var($imagem, FILTER_VALIDATE_URL)
            && in_array(strtolower(parse_url($imagem, PHP_URL_SCHEME)), ['http', 'https'], true)
        );

        if (!$camposValidos || !$imagemValida || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $preco)) {
            http_response_code(422);
            $erro = 'Informe nome, categoria, descrição e um preço válido. Para a imagem, use uma URL HTTP ou HTTPS.';
        } else {
            $dados = [
                $produto['nome'], $produto['categoria'], $produto['descricao'],
                $preco, (int) $produto['disponivel'], $imagem,
            ];
            if ($acao === 'editar') {
                $consulta = $pdo->prepare(
                    'UPDATE produtos SET nome = ?, categoria = ?, descricao = ?, preco = ?, disponivel = ?, imagem = ? WHERE id = ?'
                );
                $dados[] = $id;
            } else {
                $consulta = $pdo->prepare(
                    'INSERT INTO produtos (nome, categoria, descricao, preco, disponivel, imagem) VALUES (?, ?, ?, ?, ?, ?)'
                );
            }
            $consulta->execute($dados);
            $_SESSION['mensagemProdutos'] = $acao === 'editar' ? 'Produto atualizado.' : 'Produto cadastrado.';
            header('Location: gerenciar-produtos.php', true, 303);
            exit;
        }
    }

    $lista = listarProdutos($pdo);
} catch (PDOException $excecao) {
    error_log($excecao->getMessage());
    http_response_code(503);
    $erro = 'O banco de dados está indisponível. Inicie o MySQL e importe mercadinho.sql.';
    $paginaDisponivel = false;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerenciar produtos - Mercadinho do IFF</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">Mercadinho do IFF</a>
      <a class="nav-link text-white" href="compras.php">Compras</a>
    </div>
  </nav>
  <main class="container my-4">
    <h1>Gerenciar produtos</h1>
    <?php if ($mensagem !== ''): ?>
      <p class="alert alert-success" role="status"><?= escaparCampo($mensagem) ?></p>
    <?php endif; ?>
    <?php if ($erro !== ''): ?>
      <p class="alert alert-danger" role="alert"><?= escaparCampo($erro) ?></p>
    <?php endif; ?>
    <?php if ($paginaDisponivel): ?>
      <?php if ($acao === 'excluir'): ?>
        <section class="card card-body mb-4">
          <h2 class="h4">Excluir produto</h2>
          <p>Confirma a exclusão de <strong><?= escaparCampo($produto['nome']) ?></strong>?</p>
          <form action="gerenciar-produtos.php" method="post">
            <input type="hidden" name="token" value="<?= $token ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-danger" name="acao" value="excluir">Confirmar exclusão</button>
            <a class="btn btn-outline-secondary" href="gerenciar-produtos.php">Cancelar</a>
          </form>
        </section>
      <?php else: ?>
        <section class="card card-body mb-4">
          <h2 class="h4"><?= $acao === 'editar' ? 'Editar produto' : 'Cadastrar produto' ?></h2>
          <form action="gerenciar-produtos.php" method="post">
            <input type="hidden" name="token" value="<?= $token ?>">
            <?php if ($acao === 'editar'): ?>
              <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>
            <div class="row g-3 mb-3">
              <label class="col-md-6">Nome
                <input class="form-control" name="nome" placeholder="Ex.: Arroz" maxlength="120" value="<?= escaparCampo($produto['nome']) ?>" required>
              </label>
              <label class="col-md-6">Categoria
                <input class="form-control" name="categoria" placeholder="Ex.: Mercearia" maxlength="80" value="<?= escaparCampo($produto['categoria']) ?>" required>
              </label>
              <label class="col-12">Descrição
                <textarea class="form-control" name="descricao" placeholder="Ex.: Arroz tipo 1, pacote de 5 kg" maxlength="500" required><?= escaparCampo($produto['descricao']) ?></textarea>
              </label>
              <label class="col-md-4">Preço em reais
                <input class="form-control" name="preco" placeholder="Ex.: 24,90" inputmode="decimal" maxlength="11" value="<?= escaparCampo($produto['preco']) ?>" required>
              </label>
              <label class="col-md-8">URL da imagem (opcional)
                <input class="form-control" type="url" name="imagem" placeholder="https://exemplo.com/arroz.jpg" maxlength="500" value="<?= escaparCampo($produto['imagem']) ?>">
              </label>
              <label class="col-12">
                <input class="form-check-input" type="checkbox" name="disponivel" value="1" <?= $produto['disponivel'] ? 'checked' : '' ?>>
                Em estoque
              </label>
            </div>
            <button class="btn btn-primary" name="acao" value="<?= $acao === 'editar' ? 'editar' : 'cadastrar' ?>">Salvar produto</button>
            <?php if ($acao === 'editar'): ?>
              <a class="btn btn-outline-secondary" href="gerenciar-produtos.php">Cancelar</a>
            <?php endif; ?>
          </form>
        </section>
      <?php endif; ?>
      <h2 class="h4">Produtos cadastrados</h2>
      <?php if ($lista === []): ?>
        <p>Nenhum produto cadastrado.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead>
            <tbody>
              <?php foreach ($lista as $item): ?>
                <tr>
                  <td><?= escaparCampo($item['nome']) ?></td>
                  <td><?= escaparCampo($item['categoria']) ?></td>
                  <td><?= precoFormatado($item['preco']) ?></td>
                  <td><?= $item['disponivel'] ? 'Em estoque' : 'Esgotado' ?></td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="?acao=editar&amp;id=<?= (int) $item['id'] ?>">Editar</a>
                    <a class="btn btn-sm btn-outline-danger" href="?acao=excluir&amp;id=<?= (int) $item['id'] ?>">Excluir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>
</html>
