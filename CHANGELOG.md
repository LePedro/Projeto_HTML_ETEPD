# Changelog

Todas as mudanças importantes do projeto estão listadas aqui, da versão mais nova para a mais antiga.

## [Não lançado]

### Adicionado
- Cadastro de usuário com setor e perfil, mensagens de erro em cada campo e máscara de CPF.
- Página de usuários com listagem, busca por nome ou e-mail e setor e perfil de cada um.
- Exclusão lógica de usuário com janela de confirmação. O usuário recebe status Baixa e a data fica guardada.
- Tabela de auditoria que registra cadastros e baixas.
- Logout com link Sair no menu.
- README e documentação na pasta `docs/`.

### Corrigido
- Usuários com baixa não conseguem mais fazer login.
- Cadastro mostra a mensagem de sucesso e leva para o login.

### Alterado
- A configuração do banco de dados saiu do código e foi para `config/banco.php`, que não vai para o Git.
- O banco de dados ganhou as tabelas `setores`, `perfis` e `auditoria_usuarios`.

## [1.0.0] - 2026-11-25

### Adicionado
- Catálogo de livros e quadrinhos a partir do banco de dados.
- Carrinho de compras guardado no navegador.
- Página de contato e página sobre o projeto.
