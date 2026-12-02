# Telas e fluxos

## Mapa de telas

| Tela | Arquivo | Quem acessa | O que faz |
|---|---|---|---|
| Home | `index.php` | Todos | Página inicial, com atalhos para livros e quadrinhos. |
| Livros | `livros.php` | Todos | Lista os livros cadastrados. Botão "Adicionar ao carrinho". |
| Quadrinhos | `quadrinhos.php` | Todos | Lista os quadrinhos cadastrados. Botão "Adicionar ao carrinho". |
| Carrinho | `carrinho.php` | Todos | Mostra os itens e o total. Botão "Finalizar compra" esvazia o carrinho. |
| Cadastro | `cadastro.php` | Todos | Formulário para criar conta. |
| Login | `login.php` | Todos | Formulário de e-mail e senha. |
| Usuários | `usuarios.php` | Logado | Lista, busca e botão Excluir (dar baixa). |
| Dashboard | `dashboard.php` | Logado | Mostra nome, CPF e endereço do usuário, o total de livros e de quadrinhos e uma tabela de exemplo com dados fixos. |
| Contato | `contato.php` | Todos | Formulário visual de contato. Ainda não envia mensagens. |
| Sobre | `sobre.php` | Todos | Descrição do projeto. |

## Arquivos que só processam dados

Esses arquivos não mostram tela. Recebem um envio, fazem o trabalho e redirecionam.

| Arquivo | Método | Recebe | Faz | Redireciona para |
|---|---|---|---|---|
| `login.php` | POST | e-mail e senha | Confere a senha com `password_verify()` e abre a sessão. | `login.php` com erro, ou `dashboard.php` |
| `cadastro.php` | POST | nome, e-mail, senha, CPF, setor e perfil | Valida os campos, grava o usuário e a auditoria. | `login.php` com mensagem de sucesso, ou a própria página com os erros |
| `usuarios_excluir.php` | POST | id do usuário e token CSRF | Confere o token, muda o status para Baixa e grava a auditoria. | `usuarios.php` com mensagem |
| `logout.php` | GET | nada | Encerra a sessão. | `index.php` |

## Fluxo: fazer um cadastro

```mermaid
flowchart TD
    A[Visitante abre cadastro.php] --> B[Preenche o formulário]
    B --> C{Campos válidos?}
    C -- não --> D[Mostra o erro embaixo do campo]
    D --> B
    C -- sim --> E{E-mail ou CPF já existe?}
    E -- sim --> F[Mostra: já existe um cadastro]
    F --> B
    E -- não --> G[Grava o usuário e a auditoria]
    G --> H[login.php com mensagem de sucesso]
```

## Fluxo: dar baixa em um usuário

```mermaid
flowchart TD
    A[Usuário logado abre usuarios.php] --> B[Clica em Excluir]
    B --> C[Janela de confirmação]
    C -- Cancelar --> A
    C -- Confirmar --> D[usuarios_excluir.php recebe POST]
    D --> E{Token CSRF válido?}
    E -- não --> F[Erro 403]
    E -- sim --> G{Usuário existe e está Ativo?}
    G -- não --> H[Mensagem informando o motivo]
    G -- sim --> I[Status vira Baixa e grava auditoria]
    I --> J[Volta para usuarios.php com mensagem]
    H --> J
```

## Prints das telas

Os prints ficam em `docs/telas/`, com nomes numerados, por exemplo `05-cadastro.png`. O manual do usuário usa essas imagens.
