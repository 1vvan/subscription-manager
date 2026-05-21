# Subscription Manager

Web-приложение для учёта платных подписок. Стек: Vue 3 + Vuetify 3 (фронт) и Laravel 11 + MySQL 8 (бэк).

## Требования

- PHP 8.2+, Composer
- Node.js 18+, npm
- Docker (для MySQL)

## Запуск

### 1. База данных

```bash
docker compose up -d
```

### 2. Backend

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

API доступно на `http://localhost:8000`.

### 3. Frontend

```bash
cd frontend
npm install
npm run dev
```

Приложение доступно на `http://localhost:5173`.
