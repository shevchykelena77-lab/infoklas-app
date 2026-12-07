# Інфо-клас — навчальний
 вебзастосунок
- Автор: Олена, група 1МВПОЗ
Навчальний вебзастосунок «Інфо-клас» — сайт вчителя інформатики (матеріали, завдання, тести).

## Вимоги до середовища

- PHP 8.2+ (розширення pdo_mysql, mbstring, curl)
- Composer 2.x
- Node.js LTS та npm
- Git, VS Code
- (за бажанням) MySQL/MariaDB

## Встановлення й запуск

```bash
composer install
cp .env.example .env
php scripts/check-env.php
php -S localhost:8000 -t public
```

Перевірка: http://localhost:8000/health повертає JSON зі `status: ok`.

## Структура каталогів

| Каталог | Призначення |
| --- | --- |
| `public/` | єдина папка, доступна з вебу |
| `src/` | код застосунку (простір імен `App\`) |
| `config/` | налаштування |
| `database/` | SQL-схема, міграції |
| `tests/` | тести |
| `docs/` | документація |
| `storage/` | журнали, кеш (не потрапляє до Git) |
| `scripts/` | службові скрипти |

## Автор

Студент (прізвище, ім'я, група).
## Запуск

```bash
php -S localhost:8000 -t public
```

Перевірка: відкрийте http://localhost:8000/health. Сервер повертає JSON зі status ok.
