SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS mercadinho_e4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mercadinho_e4`;
CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `categoria` varchar(80) NOT NULL,
  `descricao` varchar(500) NOT NULL,
  `preco` decimal(10,2) unsigned NOT NULL,
  `disponivel` tinyint(1) NOT NULL DEFAULT 1,
  `imagem` varchar(500) NOT NULL DEFAULT '',
  `imagem_local` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produtos` VALUES
(1,'Arroz','Mercearia','Arroz 5 kg.',24.90,1,'https://phygital-files.mercafacil.com/catalogo/uploads/produto/arroz_camil_tipo_1_2kg_82bafa8c-f871-446d-9645-f442278787c5.jpg','img/arroz.svg'),
(2,'Feijão','Mercearia','Feijão 1 kg.',7.49,1,'https://mambodelivery.vtexassets.com/arquivos/ids/167357-150-auto?aspect=true&height=auto&v=637883236210600000&width=150','img/feijao.svg'),
(3,'Macarrão','Mercearia','Macarrão 500 g.',4.99,1,'https://assets.ibecom.com.br/ib.item.image.large/l-c03ac1fe24ea4256963f9b7b6f24f8ce.jpeg','img/macarrao.svg'),
(4,'Detergente','Produtos de limpeza','Detergente líquido 500 ml.',2.49,1,'https://phygital-files.mercafacil.com/petty-embalagens/uploads/produto/detergente_liquido_ype_fr_500ml_coco_b3083709-15f0-437a-8c35-982eb3295a6f.jpg','img/detergente.svg'),
(5,'Sabão em pó','Produtos de limpeza','Sabão em pó 1 kg.',12.90,1,'https://www.sondadelivery.com.br/img.aspx/sku/1660608/530/1000030027-1.jpg','img/sabao.svg'),
(6,'Água sanitária','Produtos de limpeza','Água sanitária 1 litro.',4.49,1,'https://down-br.img.susercontent.com/file/sg-11134201-7qvdu-lhz84a5rsdmcdf','img/agua_sanitaria.svg'),
(7,'Desinfetante','Produtos de limpeza','Desinfetante 500 ml.',6.99,1,'https://images.tcdn.com.br/img/img_prod/675659/desinfetante_azulim_lavanda_5_litros_675829_1_f08921f40f97ffdbc7795fea54a07ee6.jpg','img/desinfetante.svg'),
(8,'Esponja','Produtos de limpeza','Esponja para louças.',2.99,0,'https://imgprd.martinsatacado.com.br/catalogoimg/544451/01_544451_01.jpg?v=070720250734%3Bims%3D1000x','img/esponja.svg'),
(9,'Carne bovina','Açougue','Carne bovina por kg.',34.90,1,'https://supermercadolitoral.com.br/ws/media-library/fc0d243cbc844a6d9e1e6951377751d6/r.jpeg','img/carne.svg'),
(10,'Frango','Açougue','Frango resfriado por kg.',11.90,1,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQuaMY7vLGcF-rxvM5s7Z6BJ_-eTKUyqJMrBztSzVwdKg&s=10','img/frango.svg'),
(11,'Linguiça','Açougue','Linguiça para churrasco por kg.',18.90,1,'https://bretas.vtexassets.com/arquivos/ids/223871-150-auto?aspect=true&height=auto&v=638920185544830000&width=150','img/linguica.svg'),
(12,'Refrigerante','Bebidas','Refrigerante 2 litros.',9.99,1,'https://coopsp.vtexassets.com/arquivos/ids/215375-150-auto?aspect=true&height=auto&v=637919527287470000&width=150','img/refrigerante.svg'),
(13,'Suco','Bebidas','Suco de fruta 1 litro.',7.49,0,'https://muffatosupermercados.vtexassets.com/arquivos/ids/399476-800-auto?aspect=true&height=auto&v=638684967696200000&width=800','img/suco.svg'),
(14,'Água mineral','Bebidas','Água mineral 1,5 litro.',3.49,1,'https://cdn.shopify.com/s/files/1/0587/8487/4575/files/f550f4a6-4f65-4509-8d59-afe210e5b910_c58f280d-3ad3-4109-9387-56a74c9c575f.jpg?v=1757019335','img/agua_mineral.svg') ON DUPLICATE KEY UPDATE id = produtos.id;
