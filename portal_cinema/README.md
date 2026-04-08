# 🎬 CinePortal — Cinema, Séries & Streaming

Portal de Notícias sobre Cinema, Séries e Streaming desenvolvido em PHP com MySQL.
Trabalho Final — Disciplina de Desenvolvimento Web.

---

## 🚀 Como Instalar

### Requisitos
- PHP 7.4+
- MySQL 5.7+
- Servidor web (Apache/Nginx) ou XAMPP/WAMP

### Passo a passo

1. **Clone ou copie** a pasta `portal_cinema` para dentro do seu `htdocs` (XAMPP) ou `www` (WAMP).

2. **Importe o banco de dados:**
   - Acesse o phpMyAdmin
   - Clique em "Importar"
   - Selecione o arquivo `dump.sql`
   - Clique em "Executar"

3. **Configure a conexão** em `classes/Database.php`:
   ```php
   private $host     = "localhost";
   private $db_name  = "portal_cinema";
   private $username = "root";
   private $password = ""; // sua senha aqui
   ```

4. **Acesse no navegador:**
   ```
   http://localhost/portal_cinema/
   ```

### Usuário de teste (já no dump.sql)
| Campo | Valor |
|-------|-------|
| E-mail | admin@cineportal.com |
| Senha  | password |

---

## 📁 Estrutura de Arquivos

```
portal_cinema/
├── index.php              # Página inicial pública com listagem
├── noticia.php            # Leitura individual de notícia
├── login.php              # Login
├── cadastro.php           # Cadastro de usuário
├── logout.php             # Encerrar sessão
├── dashboard.php          # Painel do usuário logado
├── nova_noticia.php       # Criar nova notícia
├── editar_noticia.php     # Editar notícia (só o autor)
├── excluir_noticia.php    # Excluir notícia (só o autor)
├── editar_usuario.php     # Editar dados da conta
├── excluir_usuario.php    # Excluir conta
├── verifica_login.php     # Proteção de páginas privadas
├── style.css              # Estilos do portal
├── dump.sql               # Estrutura + dados do banco
├── classes/
│   ├── Database.php       # Conexão PDO
│   ├── Usuario.php        # CRUD de usuários
│   └── Noticia.php        # CRUD de notícias
└── config/
    └── conexao.php        # Instancia a conexão
```

---

## ⚙️ Funcionalidades

### Público (sem login)
- Listagem de todas as notícias na página inicial
- Filtro por categoria: Cinema, Séries, Streaming, Geral
- Leitura completa de cada notícia
- Cadastro e login de conta

### Área restrita (com login)
- Dashboard com suas publicações
- Criar, editar e excluir notícias (somente as próprias)
- Editar e excluir sua conta

---

## 🗄️ Banco de Dados

### Tabela `usuarios`
| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INT PK AI | Identificador |
| nome | VARCHAR(255) | Nome completo |
| sexo | CHAR(1) | M ou F |
| fone | VARCHAR(15) | Telefone |
| email | VARCHAR(100) UNIQUE | E-mail |
| senha | VARCHAR(255) | Hash bcrypt |
| created_at | DATETIME | Data de cadastro |

### Tabela `noticias`
| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INT PK AI | Identificador |
| titulo | VARCHAR(255) | Título |
| noticia | TEXT | Conteúdo completo |
| data | DATETIME | Data de publicação |
| autor | INT FK | Referencia usuarios.id |
| imagem | VARCHAR(255) | URL da imagem (opcional) |
| categoria | VARCHAR(50) | Cinema / Séries / Streaming / Geral |

---

## 🎨 Tecnologias

- **Backend:** PHP 7.4+ com PDO
- **Banco:** MySQL
- **Frontend:** HTML5 + CSS3 puro (sem frameworks)
- **Tipografia:** Google Fonts (Playfair Display + DM Sans)
- **Segurança:** password_hash / password_verify, prepared statements PDO

---

🚀 Bom cinema! 🎬
