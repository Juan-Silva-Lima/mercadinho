# Mercadinho do IFF

Projeto de Juan e Marcos para a disciplina de Tecnologias para Desenvolvimento de Software I. O site usa PHP e Bootstrap para exibir um catálogo dinâmico, simular compras e validar os formulários no servidor.

## Como abrir

1. Clone o repositório em C:/xampp/htdocs/mercadinho.
2. Inicie o Apache e o MySQL pelo XAMPP.
3. No phpMyAdmin (http://localhost/phpmyadmin/), importe `mercadinho.sql` para criar o banco e carregar os produtos iniciais.
4. Abra http://localhost/mercadinho/compras.php e clique em **Gerenciar produtos**.
5. Se necessário, configure as variáveis `MERCADINHO_DB_HOST`, `MERCADINHO_DB_PORTA`, `MERCADINHO_DB_USUARIO` e `MERCADINHO_DB_SENHA` com os dados do seu MySQL.

## Como o código funciona

- negocio.php guarda o nome, o slogan e o contato. As páginas usam a sintaxe curta de exibição do PHP para inserir os dados no HTML.
- `conexao.php` abre a conexão PDO. `produtos.php` consulta a tabela de produtos. O catálogo e o carrinho usam os mesmos preços e estados de estoque. A finalização simula uma compra.
- `gerenciar-produtos.php` permite cadastrar, listar, editar e excluir com confirmação. O gerenciamento está disponível no computador que executa o site.
- avaliar.php recebe quatro campos via POST. Em caso de erro, destaca os campos inválidos. Em caso de sucesso, mostra os dados recebidos na própria página. formularios.php reúne as funções de leitura, validação visual e exibição usadas pelos formulários.

## Recurso extra da E4

A busca encontra parte do nome e pode ser combinada com o filtro por categoria. Os campos enviam parâmetros GET. A consulta preparada usa `LOCATE` para procurar o trecho no nome e compara a categoria escolhida. O Codex ajudou a pesquisar como combinar os parâmetros e aplicar os filtros na mesma consulta.

## Uso de IA

Usamos o Codex para revisar o projeto existente, consultar o enunciado e o material de PHP básico e aplicar ajustes nas páginas, no catálogo, no formulário de avaliação e no carrinho.

Na E4, o Codex ajudou a interpretar o enunciado, implementar a conexão PDO, as operações de produtos e os filtros, e verificar o código.
