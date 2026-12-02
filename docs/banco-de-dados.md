# Banco de dados

O banco se chama `pedro_pages` e o script de criação é `assets/sql/loja.sql`. Esta página é o dicionário de dados: explica cada tabela e cada coluna.

As tabelas `setores`, `perfis`, `usuario`, `auditoria_usuarios` e `produtos` são usadas pelo site. As tabelas `funcionarios`, `fornecedor`, `pedidos` e `cupom` existem no script, mas ainda não são usadas pelas telas.

## setores

Guarda os setores que um usuário pode escolher no cadastro.

| Coluna | Tipo | Obrigatório | Chave | Descrição |
|---|---|---|---|---|
| id_setor | INT, auto incremento | Sim | PK | Número do setor. |
| nome | VARCHAR(100) | Sim | — | Nome do setor. |
| ativo | TINYINT(1) | Sim | — | 1 aparece no cadastro; 0 não aparece. Padrão: 1. |

## perfis

Guarda os perfis que um usuário pode escolher no cadastro.

| Coluna | Tipo | Obrigatório | Chave | Descrição |
|---|---|---|---|---|
| id_perfil | INT, auto incremento | Sim | PK | Número do perfil. |
| nome | VARCHAR(100) | Sim | — | Nome do perfil. |
| ativo | TINYINT(1) | Sim | — | 1 aparece no cadastro; 0 não aparece. Padrão: 1. |

## usuario

Guarda as contas de usuário.

| Coluna | Tipo | Obrigatório | Chave | Descrição |
|---|---|---|---|---|
| id_usuario | INT, auto incremento | Sim | PK | Número do usuário. |
| nome_usuario | VARCHAR(150) | Sim | — | Nome completo. |
| email | VARCHAR(150) | Sim | UNIQUE | E-mail usado no login. Não se repete. |
| senha | VARCHAR(255) | Sim | — | Senha guardada com `password_hash()`. |
| telefone | VARCHAR(20) | Não | — | Existe no banco; o cadastro atual ainda não preenche. |
| cpf | VARCHAR(14) | Sim | UNIQUE | CPF com 11 números. Não se repete. |
| data_cadastro | TIMESTAMP | Não | — | Data em que a conta foi criada. Padrão: data atual. |
| atualizado_em | TIMESTAMP | Não | — | Última alteração do registro. |
| baixado_em | DATETIME | Não | — | Data em que a baixa foi feita. |
| data_nascimento | DATE | Não | — | Existe no banco; o cadastro atual ainda não preenche. |
| endereco | TEXT | Não | — | Existe no banco; o cadastro atual ainda não preenche. |
| setor_id | INT | Não | FK → setores.id_setor | Setor do usuário. |
| perfil_id | INT | Não | FK → perfis.id_perfil | Perfil do usuário. |
| status | ENUM('Ativo', 'Baixa') | Sim | — | Ativo ou Baixa. Padrão: Ativo. |

## auditoria_usuarios

Guarda o histórico de cadastros e baixas.

| Coluna | Tipo | Obrigatório | Chave | Descrição |
|---|---|---|---|---|
| id_auditoria | INT, auto incremento | Sim | PK | Número do registro. |
| usuario_alvo_id | INT | Não | FK → usuario.id_usuario | Usuário que foi cadastrado ou que recebeu baixa. |
| acao | VARCHAR(20) | Sim | — | CADASTRO ou BAIXA. |
| autor | VARCHAR(100) | Sim | — | Quem fez a ação: `visitante` ou `usuario:` com o número do usuário logado. |
| data_hora | TIMESTAMP | Sim | — | Quando a ação aconteceu. Padrão: data atual. |
| resultado | VARCHAR(255) | Sim | — | Resultado da ação, por exemplo "Sucesso". |

## produtos

Guarda os livros e quadrinhos da loja.

| Coluna | Tipo | Obrigatório | Chave | Descrição |
|---|---|---|---|---|
| id_livro | INT, auto incremento | Sim | PK | Número do produto. |
| nome | VARCHAR(100) | Sim | — | Título do produto. |
| autor | VARCHAR(50) | Sim | — | Autor do produto. |
| paginas | INT | Sim | — | Número de páginas. |
| categoria | VARCHAR(50) | Não | — | Livro ou Quadrinho. A página de cada categoria filtra por esse campo. |
| capa | VARCHAR(15) | Sim | — | Tipo de capa, por exemplo Normal. |
| preco | DECIMAL(10,2) | Não | — | Preço em reais. |
| estoque | INT | Sim | — | Quantidade disponível. |
| descricao | VARCHAR(250) | Não | — | Texto curto sobre o produto. |
| imagem | VARCHAR(100) | Não | — | Nome do arquivo em `assets/img/`. |

## Tabelas que ainda não são usadas pelas telas

| Tabela | Para que serviria |
|---|---|
| funcionarios | Cadastro de funcionários da loja (nome, e-mail, telefone, CPF, endereço). |
| fornecedor | Cadastro de fornecedores (nome, CNPJ, telefone). |
| pedidos | Pedidos feitos pelos usuários, com quantidade, status, prazo e preço total. |
| cupom | Cupons de desconto, com valor. |

## Padrão de nomes usado

- Tabelas em minúsculas, como `setores` e `produtos`.
- Colunas em snake_case, como `criado_em` e `preco`.
- Chave estrangeira com o nome do campo de origem, como `setor_id` e `perfil_id`.
- Sem acento e sem espaço nos nomes de tabelas e colunas.