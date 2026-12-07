# NASA Aggregator

Вебзастосунок для перегляду даних NASA: астрономічних медіа (APOD), навколоземних астероїдів, їхніх зближень із Землею та персонального списку спостереження.

## Можливості

- Головна сторінка та Dashboard з оглядом даних NASA.
- NASA Media: перегляд імпортованих APOD (зображення й відео).
- Asteroids: каталог астероїдів, параметри зближення та індикатори потенційної небезпеки.
- Watchlist: особистий список астероїдів із нотатками.
- Реєстрація, вхід, підтвердження email, профіль та відновлення пароля.
- Адаптивний інтерфейс, світла й темна теми.
- Локальне зберігання APOD і оптимізовані WebP-прев'ю (для зображень, які підтримуються обробником).

## Технології

Laravel 13 / PHP 8.5 (Docker Sail), MySQL 8.4, Blade, Tailwind CSS, Alpine.js, Vite, Docker Compose.

## Перший запуск

**Потрібні:** Git, Docker Desktop із запущеним Docker Engine, а для початкового встановлення — Composer і PHP на комп'ютері. Якщо залежності `vendor/` вже встановлені, крок `composer install` можна пропустити.

```powershell
# У корені репозиторію
composer install
Copy-Item .env.example .env
```

У файлі `.env` перевірте параметри:

```dotenv
APP_NAME="NASA Aggregator"
APP_URL=http://localhost
APP_PORT=80
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=nasa_aggregator
DB_USERNAME=sail
DB_PASSWORD=
QUEUE_CONNECTION=database
NASA_API_KEY=YOUR_NASA_API_KEY
NASA_API_BASE_URL=https://api.nasa.gov
```

`NASA_API_KEY` отримайте на [api.nasa.gov](https://api.nasa.gov/). Це приватний ключ: **не додавайте `.env` до Git**. Значення `DB_PASSWORD` має бути узгоджене з параметрами MySQL у `compose.yaml`.

```powershell
docker compose up -d --build
docker compose exec laravel.test php artisan key:generate
docker compose exec laravel.test php artisan migrate
docker compose exec laravel.test php artisan storage:link
docker compose exec laravel.test npm install
docker compose exec laravel.test npm run build
docker compose exec laravel.test php artisan config:clear
```

Відкрийте [http://localhost](http://localhost). За потреби для активної розробки замість збірки запустіть `docker compose exec laravel.test npm run dev` (порт Vite — 5173). Контейнери `queue` і `scheduler` описані в `compose.yaml`; перевіряйте їхній стан через `docker compose ps`.

> Якщо порт 80 зайнятий, встановіть інший `APP_PORT` у `.env` та відповідний порт у `APP_URL`, після чого перезапустіть контейнери. Не запускайте `docker compose down -v` без потреби: `-v` видаляє томи, зокрема дані MySQL.

## Імпорт NASA

Імпорт вимагає налаштованого `NASA_API_KEY` та доступу до NASA API.

```powershell
# Імпортувати APOD (типово за попередню добу UTC)
docker compose exec laravel.test php artisan nasa:fetch-apod

# Імпортувати APOD за конкретну дату
docker compose exec laravel.test php artisan nasa:fetch-apod --date=2026-11-26

# Поставити в чергу імпорт астероїдів за останні 7 днів
docker compose exec laravel.test php artisan nasa:fetch-asteroids --days=7

# Перерахувати збережені індекси небезпеки
docker compose exec laravel.test php artisan nasa:recalculate-hazard
```

Для виконання поставлених у чергу завдань потрібен працюючий контейнер `queue`. Статус дивіться через `docker compose ps` і `docker compose logs queue`.

### Історичний імпорт і щоденні оновлення

Виконайте `docker compose exec laravel.test php artisan migrate`, щоб база могла зберігати довгі підписи авторів APOD. Після запуску сервісів `queue` та `scheduler` запустіть історичний імпорт за потрібний період. Наприклад, для трьох років до вчорашнього дня:

```powershell
$historyStart = [DateTime]::UtcNow.AddYears(-3).ToString('yyyy-MM-dd')
docker compose exec laravel.test php artisan nasa:backfill $historyStart
```

Другий аргумент задає кінцеву дату включно. Параметр `--only=apod` або `--only=asteroids` обмежує імпорт одним набором даних. Імпортер запитує зближення інтервалами до семи днів і пропускає вже збережені дати APOD. Після переривання можна повторити команду або вказати коротший діапазон. Дати APOD, для яких NASA не повернула запис або повернула невалідні дані, відображаються в консолі.

Laravel Scheduler щодня о 03:00 UTC ставить у чергу імпорт астероїдів за попередні сім днів, а о 09:00 UTC заповнює пропущені APOD за такий самий період. Автоматичні задачі працюють, поки запущено Docker і сервіси `scheduler` та `queue`. Перелік завдань показує команда `docker compose exec laravel.test php artisan schedule:list`.

### WebP-прев'ю APOD

```powershell
docker compose exec laravel.test php artisan apod:optimize-images
```

Ця команда створює прев'ю для вже завантажених локальних зображень (якщо доступна бібліотека PHP GD). Оригінали зберігаються; за відсутності прев'ю застосунок може використати вихідний файл. Для коректної видачі файлів потрібне `php artisan storage:link`.

## Пошта та відновлення пароля

Стандартний режим `MAIL_MAILER=log` **не надсилає листи**: повідомлення потрапляють у `storage/logs/laravel.log`. Для реального надсилання через Gmail SMTP змініть **лише локальний** `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=YOUR_GMAIL_ADDRESS
MAIL_PASSWORD=YOUR_GOOGLE_APP_PASSWORD
MAIL_FROM_ADDRESS=YOUR_GMAIL_ADDRESS
MAIL_FROM_NAME="NASA Aggregator"
```

Потрібен [Google App Password](https://myaccount.google.com/apppasswords) для облікового запису з двоетапною перевіркою. Пароль застосунку вставляйте без пробілів. Ніколи не публікуйте SMTP-паролі та токени скидання пароля. Після змін виконайте:

```powershell
docker compose exec laravel.test php artisan config:clear
```

Перевірка: відкрийте `/forgot-password`, замовте лист для зареєстрованого облікового запису, перейдіть за посиланням і встановіть новий пароль. Посилання з `http://localhost` відкривається лише в локальному середовищі; після розгортання змініть `APP_URL` на публічну HTTPS-адресу. Для продакшену бажаний окремий транзакційний поштовий сервіс.

## Перевірки якості

```powershell
docker compose exec laravel.test php artisan test
docker compose exec laravel.test ./vendor/bin/pint --test
docker compose exec laravel.test npm run build
docker compose exec laravel.test php artisan view:cache
docker compose exec laravel.test php artisan view:clear
git diff --check
```

Для Stage 8 локально перевірено адаптивність та Lighthouse Mobile. Результати Lighthouse змінюються залежно від середовища; вони не є гарантією такої самої продуктивності на іншому комп'ютері чи сервері.

## Командна робота

1. Починайте зміни від актуальної `main` у власній гілці `feature/...`.
2. Перед комітом запускайте тести та збірку.
3. Не комітьте `.env`, `vendor/`, `node_modules/`, локальні логи, БД, згенеровані файли в `storage/` або `public/build/`.
4. Створюйте Pull Request із коротким описом змін і результатів перевірок.

Цей README описує локальне середовище проєкту. Налаштування публічного хостингу, поштових секретів та продуктивності потрібно виконувати окремо для конкретного сервера.
