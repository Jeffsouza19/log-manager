# Log Manager

Sistema de gerenciamento de entregadores e pedidos, construído com **Laravel 8** e **Tailwind CSS**. O sistema possui uma listagem dos motoristas com a totalidade de seus pedidos e das entregas que foram feitas. No modal de pedidos podemos alterar o status da entrega, no modal de entregas podemos visualizar os detalhes da entrega, podendo ser alterado o endereço em qualquer modal, seja de pedidos ou entregas.

## Pré-requisitos

- PHP >= 7.3
- Composer
- Node.js >= 20 e npm
- MySQL 8.0
    
    ou
- Docker + Docker Compose 

---


## Stack

- **Backend:** Laravel 8 + PHP 7.3+
- **Frontend:** Tailwind CSS 3 + vanilla JavaScript
- **Banco de dados:** MySQL 8.0 (via Docker ou local)
- **Containerização:** Docker

---

## 1. Clonar o repositório

```bash
git clone https://github.com/Jeffsouza19/log-manager.git
cd log-manager
```

## 2. Instalar dependências PHP

```bash
composer install
```
ou com docker
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v $(pwd):/var/www/html \
    -w /var/www/html \
    laravelsail/php74-composer:latest \
    composer install
```

## 3. Instalar dependências JavaScript

```bash
npm install
```

ou com docker

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v $(pwd):/var/www/html \
    -w /var/www/html \
    node:20 \
    npm install
```

## 4. Configurar o arquivo de ambiente

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

ou com docker

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v $(pwd):/var/www/html \
    -w /var/www/html \
    php:7.4-zts-alpine \ 
    php artisan key:generate
```

## 5. Configurar o banco de dados

Edite o `.env` com as credenciais do seu banco ou use o `docker-compose.yml` incluso.

### Opção A — Usar Docker (recomendado)

```bash
# Subir os containers (Laravel + MySQL)
docker compose up -d

# Criar o banco de dados dentro do container MySQL
docker compose exec mysql mysql -u sail -p{sua_senha_aqui} -e "CREATE DATABASE IF NOT EXISTS laravel;"

# Rodar as migrations
docker compose exec laravel.app php artisan migrate

# Popular o banco com dados de exemplo
docker compose exec laravel.app php artisan db:seed
```

### Opção B — Banco local

Edite o `.env` com os dados do seu MySQL local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=log_manager
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

```bash
php artisan migrate
php artisan db:seed
```


#### Obs.: *É necessário popular o banco com dados de exemplo para que o sistema funcione corretamente. Não foi criado endpoint para criação nem para vincular uma entrega a um motorista.*


## 6. Compilar assets de front-end

```bash
# Desenvolvimento 
npm run dev

# Desenvolvimento (com hot reload)
npm run watch

# Produção (minificado)
npm run prod
```

## 7. Iniciar o servidor

```bash
php artisan serve
```

A aplicação estará disponível em `http://localhost:8000/drivers`.

Obs.: Se estiver utilizando o Docker não é necessario rodar o comando `php artisan serve`, ao rodar
`docker compose up -d` sua aplicação estará rodando em `http://localhost/drivers` utilizando a porta 80, caso o container não esteja rodando valide se existe algum processo ocupando a porta 80.

---

## Comandos úteis

| Comando                            | Descrição                               |
|------------------------------------|-----------------------------------------|
| `php artisan migrate`              | Executa as migrations do banco          |
| `php artisan migrate:fresh`        | Recria o banco do zero (drop + migrate) |
| `php artisan migrate:fresh --seed` | Recria e popula o banco                 |
| `php artisan db:seed`              | Executa os seeders                      |
| `php artisan serve`                | Inicia o servidor de desenvolvimento    |
| `npm run dev`                      | Compila assets em modo desenvolvimento  |
| `npm run watch`                    | Compila com hot reload (watch)          |
| `npm run prod`                     | Compila assets para produção            |
| `docker compose up -d`             | Sobe os containers Docker               |
| `docker compose down`              | Para os containers                      |
| `php artisan route:list`           | Lista todas as rotas registradas        |



#### *Obs.: Se estiver utilizando o Docker, adicione `docker compose exec laravel.app` antes dos comandos acima*

## Estrutura do projeto

```
log-manager/
├── app/
│   ├── Http/Controllers/   # Controladores (DriverController, etc.)
│   └── Services/           # Lógica de negócio (DriverService, etc.)
├── config/                 # Arquivos de configuração do Laravel
├── database/
│   ├── migrations/         # Estrutura do banco
│   └── seeders/            # Dados de exemplo
├── public/
│   ├── css/app.css         # CSS compilado (Tailwind)
│   └── js/drivers.js       # JavaScript do módulo de entregadores
├── resources/
│   └── views/              # Templates Blade
│       ├── components/     # Componentes reutilizáveis (modal, tabela)
│       └── partials/       # Partials carregados via AJAX
├── routes/                 # Definição de rotas
├── docker/                 # Dockerfiles (PHP 7.4 a 8.3)
├── docker-compose.yml      # Definição dos serviços
├── .env                    # Variáveis de ambiente
├── composer.json           # Dependências PHP
└── package.json            # Dependências JS + scripts
```

---
