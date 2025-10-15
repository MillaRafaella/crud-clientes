# CRUD de Clientes (PHP 8 + PDO + MySQL)

Aplicação simples para **cadastrar, listar, editar e excluir** clientes.

## Requisitos
- PHP 7.4+ (testado no PHP 8.x)
- MySQL/MariaDB (padrão do XAMPP) — ou SQLite (opcional)

## Estrutura
```
app/
  Controllers/ClientController.php
  Models/Client.php
  Views/clients/{
    index.php, create.php, edit.php, form.php
  }
  Views/layout/{header.php, footer.php}
  Database.php
  config.php
  helpers.php
public/
  index.php
sql/
  schema.sql
```

## Configuração do Banco
1. Abra o **phpMyAdmin**: http://localhost/phpmyadmin  
2. Execute o arquivo `sql/schema.sql` para criar o banco **meu_crud** e a tabela **clients**.

**Credenciais padrão do XAMPP**: usuário `root`, senha vazia.

Se preferir **SQLite**, edite `app/config.php`:
```php
'driver' => 'sqlite',
'sqlite_path' => __DIR__ . '/../sql/database.sqlite',
```
> Com SQLite não há `schema.sql`: na primeira conexão o arquivo será usado diretamente.

## Como rodar
- **Apache (XAMPP)**: copie a pasta do projeto para `C:\xampp\htdocs\php-crud-clientes` e acesse  
  `http://localhost/php-crud-clientes/public/`

- **Servidor embutido do PHP**:
  ```bash
  cd php-crud-clientes/public
  php -S localhost:8000
  ```
  Acesse `http://localhost:8000`

## Funcionalidades
- Listagem com **paginação** (10 por página)
- **Busca** por nome/e-mail
- Criar, editar, excluir
- **Validação** (nome/e-mail obrigatórios, e-mail válido)
- **Proteção a SQL Injection** via **PDO + prepared statements**
- **CSRF** simples em formulários
- Estilo com **Bootstrap 5 (CDN)**

## Observações
- O campo `email` é **único** (constraint no banco). Em caso de duplicidade, o sistema exibe mensagem.
- O campo `data_cadastro` é automático (TIMESTAMP).

## Licença
Livre para uso educacional e comercial.

_Build gerado em 2025-10-15T16:24:54_
