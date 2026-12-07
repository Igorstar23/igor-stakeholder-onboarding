# Laravel Lab

Навчальний Laravel-проєкт для роботи з маршрутизацією, контролерами, конфігурацією, базою даних та автоматизованим тестуванням.

> Усі команди нижче виконуються з каталогу `apps/laravel-lab`, якщо не зазначено інше.

## 1. Install

Встановлення PHP-залежностей проєкту:

```bash
composer install
```

## 2. Environment Setup

Створення локального файлу конфігурації `.env` на основі шаблону:

```bash
cp .env.example .env
```

Налаштування підключення до MySQL у `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_lab
DB_USERNAME=root
DB_PASSWORD=
```

Необхідно ввести власний пароль MySQL у `DB_PASSWORD`, якщо він використовується.

Файл `.env` містить локальні налаштування та секрети. Він не повинен додаватися до Git.

## 3. Key Generation

Генерація ключа застосунку:

```bash
php artisan key:generate
```

**Expected result:** повідомлення `Application key set successfully.`

## 4. Database Setup

Переконайся, що сервер MySQL запущений, і підключись до нього:

```bash
mysql -u root -p
```

Створи базу даних:

```sql
CREATE DATABASE laravel_lab
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Після створення бази вийди з MySQL:

```sql
exit;
```

Виконай міграції Laravel:

```bash
php artisan migrate
```

**Expected result:** Laravel створить необхідні таблиці бази даних, зокрема `users`, `cache`, `jobs` та `migrations`.

## 5. Run

Запуск локального сервера:

```bash
php artisan serve
```

**Expected result:** повідомлення про запуск сервера за адресою:

```text
http://127.0.0.1:8000
```

Доступні endpoints:

| Method | URL | Expected result |
|---|---|---|
| GET | `http://127.0.0.1:8000/health` | HTTP 200, `{"status":"ok"}` |
| GET | `http://127.0.0.1:8000/training/info` | HTTP 200, JSON з версіями PHP, Laravel та середовищем |

Приклад відповіді `/health`:

```json
{
    "status": "ok"
}
```

Приклад відповіді `/training/info`:

```json
{
    "php_version": "8.6.0",
    "laravel_version": "13.45.0",
    "environment": "local"
}
```

Версії PHP та Laravel залежать від встановленого середовища.

## 6. Test

Запуск автоматизованих тестів:

```bash
php artisan test
```

**Expected result:** усі тести проходять успішно.

Тести перевіряють:

- `GET /health` — HTTP 200 та точну JSON-відповідь зі статусом `ok`.
- `GET /training/info` — HTTP 200, структуру відповіді та версію Laravel.
- `GET /training/missing` — HTTP 404.