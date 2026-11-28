# KonLivro — Sistema de Gestão de Livraria

Sistema web completo (CRUD) desenvolvido para o gerenciamento administrativo de acervo de livrarias, permitindo cadastrar, consultar, pesquisar, editar e excluir livros integrados a um banco de dados relacional.

---

## Funcionalidades

* **Painel Inicial (`index.html`):** Exibe indicadores dinâmicos com o total de títulos cadastrados, quantidade total de exemplares em estoque e busca rápida no catálogo.
* **Cadastro de Livros (`cadastrar.html`):** Formulário com validação no front-end e back-end para inserção de título, autor, categoria e quantidade em estoque.
* **Catálogo Paginado (`lista.html`):** Listagem completa do acervo com paginação (10 itens por página), filtro de busca ignorando acentos e ações rápidas de edição e exclusão.
* **Edição de Registros (`editar.html`):** Carregamento dinâmico dos dados pelo ID do livro, controle de alterações não salvas, botão para restaurar dados originais e atualização no banco.
* **Exclusão Segura:** Remoção de registros do catálogo mediante confirmação do usuário via requisições assíncronas (`Fetch API`).

---

## Tecnologias Utilizadas

* **Front-end:** HTML5 semântico, CSS3, JavaScript (ES6+, Fetch API, manipulação segura de DOM).
* **Back-end:** PHP 8+ (arquitetura procedural com `MySQLi` e *Prepared Statements* para prevenção contra SQL Injection).
* **Banco de Dados:** MySQL / MariaDB (via XAMPP).

---

## Estrutura de Pastas

```text
konlivro/
├── CSS/
│   └── estilo.css          # Estilização editorial do sistema
├── HTML/
│   ├── index.html          # Página inicial e visão geral do acervo
│   ├── cadastrar.html      # Formulário de cadastro de livros
│   ├── lista.html          # Catálogo paginado com busca e ações
│   └── editar.html         # Formulário de edição de registros
├── JavaScript/
│   ├── index.js            # Lógica de indicadores e tabela da home
│   ├── cadastrar.js        # Validação do formulário de cadastro
│   ├── lista.js            # Paginação, busca e exclusão via API
│   └── editar.js           # Carregamento por ID e controle de edição
├── PHP/
│   ├── conexao.php         # Configuração de conexão com o MySQL
│   ├── cadastrar.php       # Endpoint de inserção (INSERT)
│   ├── listar.php          # Endpoint de listagem em JSON (SELECT)
│   ├── buscar_livro.php    # Endpoint de busca por ID (SELECT WHERE)
│   ├── editar.php          # Endpoint de atualização (UPDATE)
│   └── excluir.php         # Endpoint de remoção (DELETE)
├── SQL/
│   └── banco.sql           # Script de criação do banco e tabela
└── README.md               # Documentação do projeto
```

---

http://localhost/konlivro/HTML/index.html

---

## Autor

* Murilo Konzen / RA - 8211838 / Curso - ADS / Disciplina - Programaçao Web
