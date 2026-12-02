# Guia de instalação

## Requisitos

- XAMPP com Apache e MySQL
- PHP 8.1 ou superior (já vem no XAMPP recente)
- Navegador atualizado (Chrome, Edge, Firefox ou Brave)

## Passo a passo

1. Abra o painel do XAMPP e clique em **Start** no Apache e no MySQL.
2. Copie a pasta `Projeto_HTML_ETEPD` para `C:\xampp\htdocs\`.
3. Abra `http://localhost/phpmyadmin` no navegador.
4. Clique em **Importar**, escolha o arquivo `assets/sql/loja.sql` e clique em **Executar**.
   Esse arquivo apaga e recria o banco `pedro_pages`. Use apenas em ambiente de estudo.
5. Abra `config/banco.php`, que já está no projeto, e confira os valores da tabela abaixo.
6. Acesse `http://localhost/Projeto_HTML_ETEPD/`.

## Configuração (config/banco.php)

| Variável | Valor padrão no XAMPP | O que é |
|---|---|---|
| `host` | `localhost` | Endereço do MySQL. |
| `banco` | `pedro_pages` | Nome do banco criado pelo `loja.sql`. |
| `usuario` | `root` | Usuário do MySQL. |
| `senha` | `''` (vazio) | Senha do usuário. Se o seu MySQL tiver senha, coloque aqui. |

O arquivo `config/banco.php` já vem no projeto com a senha vazia, como no XAMPP padrão. Se o seu MySQL tiver senha, altere o campo `senha`.

## Teste

1. Abra `http://localhost/Projeto_HTML_ETEPD/login.php`.
2. Entre com `pedro1@email.com` e senha `123456`.
3. Você deve ir para o Dashboard, com o seu nome e o total de livros e quadrinhos. Se isso aparecer, a instalação está correta.

## Problemas comuns

| Erro ou sintoma | Causa provável | Solução |
|---|---|---|
| "Sistema temporariamente indisponível" | O MySQL está desligado, a senha em `banco.php` está errada ou o banco não foi importado. | Ligue o MySQL no XAMPP, confira `banco.php` e importe o `loja.sql`. |
| `Access denied for user 'root'` no log | A senha em `banco.php` não é a do MySQL. | Ajuste o valor de `senha`. |
| `Unknown database 'pedro_pages'` no log | O `loja.sql` não foi importado. | Importe o arquivo de novo. |
| Apache não inicia | A porta 80 está ocupada, por exemplo pelo Skype ou pelo IIS. | Feche o programa que usa a porta ou troque a porta do Apache. |
| Acentos aparecem errados | O banco não está em utf8mb4. | Recrie o banco com o `loja.sql`. |
| O CPF não é formatado | A página não carrega `assets/js/usuarios.js`. | Confira a última linha de `cadastro.php` e pressione Ctrl+F5. |
| A mensagem de erro do navegador aparece no lugar das do sistema | O formulário não tem o atributo `novalidate`. | Adicione `novalidate` na tag `<form>` de `cadastro.php`. |

## Log de erros

Os erros de banco são gravados no log do PHP. No XAMPP, o arquivo costuma ficar em `C:\xampp\php\logs\php_error_log`. Quando algo der errado, procure essa linha primeiro.
