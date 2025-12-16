# Laravel Payment API (Test Assignment)

## Requirements
- Docker
- Docker Compose

## Stack
- PHP 8.2 (FPM)
- Laravel 12
- MySQL 8
- Nginx

---

## Installation

### 1. Clone repository
```bash
git clone https://github.com/Yuriy-bu/laravel-payment-test.git
cd laravel-payment-test
```

### 2. Environment
```bash
cp .env.example .env
```

### 3. Start containers
```bash
docker-compose up -d --build
```

### 4. Install dependencies
```bash
docker-compose exec app composer install
```

### 5. Generate app key
```bash
docker-compose exec app php artisan key:generate
```

### 6. Run migrations
```bash
docker-compose exec app php artisan migrate
```
