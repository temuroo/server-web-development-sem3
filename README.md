# Лабораторная работа №1 — Создание макета страниц сайта

Логунов Тимур Андреевич, группа 251-3210.

## Запуск (Windows, PowerShell)

Требуются PHP 8.2 или новее, Composer 2 и Git. PHP должен иметь стандартные расширения Laravel (в том числе mbstring, openssl, fileinfo, XML/DOM, tokenizer, ctype, PDO). Для тестов нужны расширения XML и DOM.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Открыть http://127.0.0.1:8000. Копирование .env и генерация ключа нужны только при первом запуске. Для macOS/Linux вместо Copy-Item используется cp.

База данных и npm пока не требуются. Используется Laravel 12: установка Laravel 10 из методички заблокирована Composer из-за известных уязвимостей. API Route, Blade и Controller для этих работ совместимы.

## Краткий отчёт для защиты

Цель: изучить Route и Blade.

| Требование | Реализация |
|---|---|
| Общая обёртка | resources/views/layouts/layout.blade.php |
| Header, меню, main, footer | Общий Blade-макет; в подвале ФИО и группа |
| Приветствие и «О нас» | home.blade.php, about.blade.php |
| Рендеринг страниц | routes/web.php: GET /, /about, /contacts |
| Массив контактов | Объявлен внутри маршрута /contacts и передан через view |
| Динамический вывод | contacts.blade.php: цикл @foreach |

Контакты демонстрационные.

### Что рассказать

- Route связывает HTTP-запрос и обработчик. GET используется для получения страниц.
- Blade — шаблонизатор Laravel. @extends наследует макет, @section задаёт содержимое, @yield выводит его.
- view('contacts', ['contacts' => $contacts]) передаёт переменную в шаблон.
- @foreach выводит все элементы массива. Новый элемент появится после обновления страницы.
- В фигурных скобках Blade выводит данные с экранированием HTML.

### Проверка

Открыть /, /about, /contacts; проверить ссылки, одинаковый подвал и вывод массива. В routes/web.php добавить контакт, обновить страницу.

```bash
php artisan route:list
php artisan test
```
