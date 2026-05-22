# DistribuidoraDLGA

Sistema web CRUD para gestão de uma distribuidora de produtos escolares, desenvolvido em PHP com Laravel.

---

## Tecnologias

- PHP 8.3
- Laravel 13
- MySQL
- Blade + Bootstrap 5
- MAMP (servidor local)

---

## Requisitos

- [MAMP](https://www.mamp.info/) instalado e rodando (Apache + MySQL ativos)
- PHP 8.3 no PATH do sistema
- Composer instalado

---

## Como rodar o projeto

### 1. Inicie o MAMP

Abra o MAMP e clique em **Start**. Certifique-se de que os dois semáforos (Apache e MySQL) estão verdes.

---

### 2. Clone o repositório

```bash
git clone https://github.com/dfpascoal/distribuidoradlga.git
cd distribuidoradlga
```

---

### 3. Instale as dependências PHP

```bash
composer install
```

---

### 4. Instale as dependências JavaScript

```bash
npm install
npm run build
```

---

### 5. Configure o ambiente

Copie o arquivo de exemplo e gere a chave da aplicação:

```bash
cp .env.example .env
php artisan key:generate
```

Abra o arquivo `.env` e configure a conexão com o banco:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=distribuidoradlga
DB_USERNAME=root
DB_PASSWORD=root
```

> A senha padrão do MySQL no MAMP é `root`. Ajuste se necessário.

---

### 6. Crie o banco de dados

Acesse o **phpMyAdmin** em `http://localhost/phpMyAdmin` e crie um banco chamado `distribuidoradlga` com collation `utf8mb4_unicode_ci`.

---

### 7. Execute as migrations

```bash
php artisan migrate
```

---

### 8. Crie o link de storage (para upload de logo)

```bash
php artisan storage:link
```

---

### 9. Crie o usuário administrador

```bash
php artisan db:seed
```

---

### 10. Inicie o servidor

```bash
php artisan serve
```

Acesse no navegador: **http://localhost:8000**

---

## Credenciais de acesso

| Campo | Valor |
|-------|-------|
| E-mail | `admin@distribuidoradlga.com` |
| Senha  | `admin123` |

---

## Módulos do sistema

| Módulo | Descrição |
|--------|-----------|
| Dashboard | Resumo geral com cards de indicadores |
| Fornecedores | CRUD de fornecedores dos produtos |
| Escolas | CRUD das escolas atendidas |
| Distribuidora | Cadastro dos dados da distribuidora |
| Produtos | CRUD de produtos com controle de estoque |
| Pedidos | Registro de pedidos com múltiplos produtos |
| Recibo | Geração e impressão de recibo por pedido |

---

## Estrutura do projeto

```
app/
  Http/Controllers/   → Controllers de cada módulo
  Models/             → Models com relacionamentos
database/
  migrations/         → Estrutura das tabelas
resources/
  views/              → Telas em Blade + Bootstrap 5
routes/
  web.php             → Todas as rotas do sistema
```

## Para criar um Observer, você roda esse comando no terminal:
```php artisan make:observer ProdutoObserver --model=Produto
---

## Implementando Events e Listeners no Laravel
```php artisan make:event PedidoRealizado
php artisan make:listener EnviarEmailConfirmacao --event=PedidoRealizado```
---

## Autor

Artenio Felix Oliveira de Albuquerque  
Centro Universitário Maurício de Nassau — Campus Parnaíba  
Disciplina: Framework Back-end — 2026
