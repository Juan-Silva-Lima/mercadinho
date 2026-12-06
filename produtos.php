<?php
require_once __DIR__ . '/conexao.php';

function listarProdutos(PDO $pdo, string $busca = '', string $categoria = ''): array
{
    $consulta = $pdo->prepare("
        SELECT * FROM produtos
        WHERE (:busca_vazia = '' OR LOCATE(:busca, nome) > 0)
          AND (:categoria_vazia = '' OR categoria = :categoria)
        ORDER BY id
    ");
    $consulta->execute([
        'busca_vazia' => $busca,
        'busca' => $busca,
        'categoria_vazia' => $categoria,
        'categoria' => $categoria,
    ]);

    return $consulta->fetchAll();
}

function precoFormatado(string $preco): string
{
    return 'R$ ' . number_format((float) $preco, 2, ',', '.');
}

function textoQuery(string $campo): string
{
    $valor = $_GET[$campo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}
