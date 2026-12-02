# Requisitos e regras de negócio

## Requisitos funcionais (RF)

O sistema deve fazer o seguinte:

| Código | Descrição | Prioridade |
|---|---|---|
| RF01 | O sistema deve permitir que a pessoa se cadastre com nome, e-mail, senha, CPF, setor e perfil. | Alta |
| RF02 | O sistema deve permitir que o usuário entre com e-mail e senha. | Alta |
| RF03 | O sistema deve permitir que o usuário saia da conta. | Alta |
| RF04 | O sistema deve mostrar os livros e os quadrinhos cadastrados no banco de dados. | Alta |
| RF05 | O sistema deve permitir adicionar produtos ao carrinho e mostrar o total da compra. | Alta |
| RF06 | O sistema deve listar os usuários ativos, com setor e perfil. | Alta |
| RF07 | O sistema deve permitir buscar usuários por nome ou e-mail. | Média |
| RF08 | O sistema deve permitir dar baixa em um usuário, com confirmação antes. | Alta |
| RF09 | O sistema deve registrar na auditoria cada cadastro e cada baixa. | Média |
| RF10 | Depois do login, o sistema deve mostrar os dados do usuário e o total de livros e quadrinhos cadastrados. | Média |

## Requisitos não funcionais (RNF)

Qualidades que o sistema precisa ter:

| Código | Descrição |
|---|---|
| RNF01 | As senhas devem ser guardadas com `password_hash()`, nunca em texto puro. |
| RNF02 | As consultas ao banco devem usar parâmetros, para evitar injeção de SQL. |
| RNF03 | O texto mostrado na tela deve ser protegido com `htmlspecialchars()`, pela função `e()`. |
| RNF04 | A exclusão de usuário deve aceitar apenas POST e exigir token de segurança (CSRF). |
| RNF05 | Os dados de acesso ao banco ficam em `config/banco.php`, com a senha vazia do ambiente local (XAMPP). Em um sistema real, esse arquivo não deveria ir para o repositório. |

## Regras de negócio (RN)

As regras que o sistema precisa respeitar:

| Código | Regra |
|---|---|
| RN01 | O nome deve ter pelo menos 3 caracteres. |
| RN02 | O e-mail deve ser válido e não pode estar cadastrado para outro usuário. |
| RN03 | A senha deve ter de 6 a 12 caracteres. |
| RN04 | O CPF deve ter 11 números e não pode estar cadastrado para outro usuário. A conferência dos dígitos verificadores ainda não foi feita. |
| RN05 | O setor e o perfil escolhidos no cadastro precisam estar ativos. |
| RN06 | Dar baixa não apaga o usuário. O status muda para Baixa e a data fica guardada. |
| RN07 | Usuário com status Baixa não consegue entrar no sistema. |
| RN08 | A área de usuários só abre para quem fez login. |
| RN09 | Um usuário que já teve baixa não recebe uma segunda baixa. |
| RN10 | O carrinho fica guardado no navegador de quem está comprando. |

## Histórias de usuário

**História 1: cadastro**

Como visitante, quero criar uma conta, para comprar e acompanhar meus dados.

Critérios de aceitação:
- Se algum campo estiver errado, a mensagem aparece embaixo do campo, sem apagar o que já foi digitado.
- Depois de um cadastro válido, a pessoa é levada para o login com a mensagem de sucesso.
- Um e-mail ou CPF já cadastrado não é aceito.

**História 2: gestão de usuários**

Como administrador, quero buscar um usuário pelo nome ou pelo e-mail, para encontrar rapidamente a conta que preciso.

Critérios de aceitação:
- A lista mostra apenas os usuários com status Ativo.
- A busca aceita parte do nome ou do e-mail.
- Quando nada é encontrado, aparece a mensagem "Nenhum usuário encontrado."

**História 3: baixa de usuário**

Como administrador, quero dar baixa em um usuário que não deve mais usar o sistema, para bloquear o acesso sem perder o histórico.

Critérios de aceitação:
- Antes de confirmar, uma janela pede a confirmação. Se a pessoa cancelar, nada muda.
- Depois da confirmação, o usuário some da lista e não consegue mais entrar.
- A baixa aparece na auditoria.
