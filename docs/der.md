# DER: diagrama entidade-relacionamento

O diagrama mostra as tabelas e as ligações entre elas. Ele aparece direto no GitHub.

```mermaid
erDiagram
    SETORES ||--o{ USUARIO : "agrupa"
    PERFIS ||--o{ USUARIO : "define"
    USUARIO ||--o{ AUDITORIA_USUARIOS : "aparece em"
    USUARIO ||--o{ PEDIDOS : "faz"

    SETORES {
        int id_setor PK
        varchar nome
        tinyint ativo
    }
    PERFIS {
        int id_perfil PK
        varchar nome
        tinyint ativo
    }
    USUARIO {
        int id_usuario PK
        varchar nome_usuario
        varchar email
        varchar cpf
        enum status
        int setor_id FK
        int perfil_id FK
    }
    AUDITORIA_USUARIOS {
        int id_auditoria PK
        int usuario_alvo_id FK
        varchar acao
        varchar resultado
    }
    PEDIDOS {
        int id_pedido PK
        int id_usuario FK
        varchar status_pedido
        decimal preco_total
    }
    PRODUTOS {
        int id_livro PK
        varchar nome
        decimal preco
        int estoque
    }
```

Leitura do diagrama:

- Um setor pode ter vários usuários, mas cada usuário tem no máximo um setor (relação 1:N).
- Um perfil pode ter vários usuários, mas cada usuário tem no máximo um perfil (1:N).
- Cada ação de auditoria aponta para um usuário. Um usuário pode aparecer em várias ações (1:N).
- A tabela `pedidos` ainda não é usada pelas telas. Ela aparece aqui porque já existe no banco.
- A tabela `produtos` não tem ligação com as outras no momento.
