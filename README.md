# Серверная веб-разработка — лабораторные работы 1–15

Логунов Тимур Андреевич, группа 251-3210.

Один учебный проект: PHP, Laravel 12, Blade, SQLite, Sanctum, Vue 3, Vite, Pusher и Laravel Echo. Предоставленные JSON и изображения сохранены. Группы веток: lab1-3 → lab4-6 → lab7-9 → lab10-12 → lab13-15; main — итоговая версия.

## Запуск (macOS, терминал VS Code)

На чистой копии проекта, из каталога, где находятся artisan и composer.json:

```bash
composer install
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64:' .env || php artisan key:generate
touch database/database.sqlite
php artisan config:clear
php artisan migrate --seed
npm ci
npm run build
php artisan test
php artisan serve
```

Открыть http://127.0.0.1:8000. PHP 8.2+ с pdo_sqlite, Node.js 20.19+ или 22.12+ (установленный Node 24 подходит), Composer.

Если .env уже существовал на этапе 1–6, оставь свой APP_KEY и данные БД. Проверь/измени следующие строки вручную, не создавая дубликаты:

```dotenv
DB_CONNECTION=sqlite
CACHE_DRIVER=database
QUEUE_CONNECTION=database
BROADCAST_DRIVER=log
MAIL_MAILER=log
PUSHER_APP_CLUSTER=eu
```

При смене конфигурации: `php artisan config:clear`. Повторный запуск `php artisan migrate --seed` не удаляет базу и не дублирует статьи.

Во втором терминале, в этой же папке:

```bash
php artisan queue:work
```

Остановка сервера/worker: Ctrl+C. Учебный модератор после сидера: **moderator@example.com / moderator123** (только APP_ENV=local/testing). Зарегистрированные через сайт пользователи получают роль читателя. Учебные данные не предназначены для публичного развёртывания.

## Краткий отчёт для защиты

| ЛР | Что сделано | Где смотреть в коде |
|---|---|---|
| 1 | Общий макет: header, меню, main, footer с ФИО и группой. Главная, «О нас», «Контакты». Контакты передаются массивом через view. | routes/web.php, resources/views/layouts/layout.blade.php, about.blade.php, contacts.blade.php |
| 2 | Загрузка исходного JSON через контроллер, вывод новостей и галерея полных изображений. | MainController, public/articles.json, /json-news, /galery/{id} |
| 3 | POST-форма регистрации, Request, validate(), CSRF. В исходной ветке lab1-3 результат регистрации — JSON; на следующих этапах форма сохраняет пользователя. | AuthController, resources/views/auth/signin.blade.php |
| 4 | Модель Article, миграция articles, фабрика Faker и Seeder. 6 исходных и 12 тестовых статей. | app/Models/Article.php, database/migrations, database/factories/ArticleFactory.php, DatabaseSeeder |
| 5 | CRUD новостей и пагинация по 5 записей. Формы проверяют входные данные. | ArticleController, resources/views/articles, home.blade.php |
| 6 | Регистрация с хешированием пароля, вход/выход, Sanctum, токены и auth:sanctum. | AuthController, User, routes/web.php, routes/api.php |
| 7 | Роли reader/moderator и связь User → Role. RoleSeeder. Gate::before пропускает модератора, ArticlePolicy запрещает управление читателю (403 с сообщением). @can скрывает кнопки. | Role, User, RoleSeeder, AuthServiceProvider, ArticlePolicy |
| 8 | Письмо модераторам после создания статьи. Класс письма с build() и Blade-шаблоном. | NewArticleMail, resources/views/mail/new-article.blade.php; отправка из ArticleController сохранена в VeryLongJob после ЛР 10 |
| 9 | Комментарии с полем approved. Очередь модерации: принять/отклонить, доступна только модератору. Читатель видит сообщение об ожидании, на статье только approvedComments. | Comment, CommentController, resources/views/comments/index.blade.php, articles/show.blade.php |
| 10 | Таблица jobs, драйвер database, задача VeryLongJob реализует ShouldQueue. В handle() отправляется письмо, dispatch() вызывается после сохранения статьи. | app/Jobs/VeryLongJob.php, конфигурация queue, .env.example |
| 11 | NewArticleEvent implements ShouldBroadcast. Публичный Channel('test'), broadcastWith() передаёт id и name. Vue выводит alert со ссылкой, слушая событие Echo/Pusher. | app/Events/NewArticleEvent.php, resources/js/bootstrap.js, resources/js/components/App.vue, vite.config.js |
| 12 | Database-уведомления только читателям, исключая пользователя текущего запроса. В меню — число непрочитанных и ссылки на статьи. При клике уведомление помечается прочитанным. | NewArticleNotification, NotificationController, notifications, layouts/layout.blade.php |
| 13 | Database-кеш: remember() для страниц новостей; forget() при создании для всех страниц; rememberForever() для статьи и одобренных комментариев; flush() при изменении/удалении. Модерация сбрасывает кеш конкретной статьи. | ArticleController, CommentController, миграция cache |
| 14 | Middleware RecordArticleView записывает URL успешных просмотров. Команда statistics:send подсчитывает просмотры и новые комментарии за сегодня и отправляет письмо модераторам. В Console Kernel запускается everyMinute(). | ArticleView, RecordArticleView, SendDailyStatistics, DailyStatisticsMail, app/Console/Kernel.php |
| 15 | REST API: отдельные контроллеры в API, маршруты в api.php, JSON-ответы вместо view/redirect, Sanctum Bearer и те же политики. Web-интерфейс сохранён для защиты предыдущих ЛР. | app/Http/Controllers/API, routes/api.php, tests/Postman/lab15.postman_collection.json |

## Как показать все лабораторные

1. Как гость открой главную, «О нас», «Контакты», «Новости из JSON», нажми на превью. Покажи пагинацию.
2. Зарегистрируй читателя, войди. Он не видит «Создать новость»; адрес /article/create возвращает 403.
3. Открой сайт во втором браузере или приватном окне, войди как модератор. Создай статью; проверь ошибки пустой формы. Покажи редактирование и удаление (сохрани статью для следующих пунктов).
4. Под читателем обнови страницу: в меню «Уведомления» новая статья. Открой её из списка; счётчик уменьшается.
5. Добавь комментарий от читателя. Он не виден другим до модерации. Под модератором открой «Модерация комментариев», нажми «Принять». На статье появится комментарий. Второй комментарий отклони.
6. В терминале с queue:work увидишь выполненные VeryLongJob и NewArticleEvent. В локальном журнале storage/logs/laravel.log — письмо и событие.
7. Для кеша: `php artisan tinker`, затем `Cache::get('articles.page.1')` после открытия главной. После создания новости этот ключ сбрасывается до следующего открытия.
8. Для ЛР 14 открой несколько статей, добавь комментарий и выполни:
   ```bash
   php artisan schedule:list
   php artisan schedule:run
   ```
   В журнале появится письмо с количеством просмотров и новых комментариев за текущий день. Частота everyMinute задана по условию лабораторной. Для непрерывной демонстрации есть `php artisan schedule:work`.
9. Для ЛР 15 импортируй коллекцию из tests/Postman в Postman, оставь base_url=http://127.0.0.1:8000, нажми Run collection. Она проверяет регистрацию, вход, права, CRUD, выход и отзыв токена. Используются тестовые аккаунты/статьи.

### Настройка реальных SMTP и Pusher (ЛР 8, 11, 14)

По умолчанию используются лог-драйверы: сайт не требует внешних ключей и не отправляет реальные письма. Для настоящего SMTP укажи в .env:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.mail.ru
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=адрес_твоего_почтового_аккаунта
MAIL_PASSWORD=пароль_для_приложения
MAIL_FROM_ADDRESS=адрес_твоего_почтового_аккаунта
MAIL_FROM_NAME="${APP_NAME}"
```

Поменяй e-mail модератора на доступный тебе адрес через tinker либо используй его реальный аккаунт (после назначения роли moderator). Пароль приложения не равен обычному паролю почты. Почтовый провайдер может запрещать произвольный адрес отправителя.

Для Pusher создай приложение в личном кабинете с кластером eu и заполни:

```dotenv
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_APP_CLUSTER=eu
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

Затем выполни `php artisan config:clear`, `npm run build` и перезапусти queue:work. Оставь сайт открытым в двух окнах: после создания статьи во втором окне должно появиться онлайн-уведомление без обновления страницы.
Не добавляй .env и ключи в Git.

### REST API

Запросы к http://127.0.0.1:8000/api. Для JSON можно передать Accept: application/json. Для защищённых запросов: Authorization: Bearer <токен из /api/login>.

| Метод | URL | Доступ |
|---|---|---|
| POST | /api/signin | Регистрация |
| POST | /api/login | Вход, получение токена |
| GET | /api/user | Вошедший пользователь |
| POST | /api/logout | Отзыв токена |
| GET | /api/article | Все, с пагинацией |
| GET | /api/article/{id} | Все |
| POST | /api/article | Модератор |
| PUT/PATCH | /api/article/{id} | Модератор |
| DELETE | /api/article/{id} | Модератор |

Коды: 200 — успешно, 201 — создано, 204 — удалено, 401 — не вошёл, 403 — нет прав, 404 — не найдено, 422 — ошибка валидации. Поля статьи: name, date (YYYY-MM-DD), preview_image, full_image, shortDesc, desc.

## Термины для защиты

- Route — URL и обработчик запроса. Controller — обработка запроса и выбор ответа. Blade — PHP-шаблонизатор (@extends, @section, @yield, @foreach).
- CSRF — подделка запроса от имени пользователя; токен @csrf защищает изменяющие запросы веб-форм.
- Eloquent — ORM. Migration описывает таблицы, Factory/Faker генерируют данные, Seeder заполняет таблицы. CRUD — создание, чтение, изменение, удаление.
- Аутентификация — проверка личности, авторизация — проверка прав. Sanctum — сессионная и токенная аутентификация; Gate — шлюз проверки, Policy — правила для модели.
- Mail — отправка почты. Queue — очередь задач, Job — задача, worker — процесс обработки. Broadcast — рассылка событий в реальном времени. Vue/Echo показывают сообщение без перезагрузки.
- Notification — уведомление конкретного пользователя; database-канал хранит данные и read_at.
- Cache — временное хранение результата; remember/rememberForever получают или записывают данные, forget удаляет ключ, flush очищает кеш.
- Middleware — промежуточный обработчик запроса, Command — консольная команда, Scheduler — запуск команды по расписанию.
- REST API — HTTP-интерфейс для работы с ресурсами, возвращающий данные (JSON), а не страницы HTML.

## Проверка

- ЛР 1–3: исходная версия проверена на Mac, 10 тестов / 54 проверки.
- ЛР 4–6: 19 тестов / 132 проверки.
- ЛР 7–9: 22 теста / 164 проверки.
- ЛР 10–12: 24 теста / 185 проверок.
- ЛР 13–15: 28 тестов / 250 проверок. Используется отдельная SQLite-база в памяти.
- Сборка Vue/Vite выполнена, npm audit — 0 известных уязвимостей.
- HTTP-проверка на чистой SQLite-базе: открытие страниц, сборка фронтенда, CSRF, регистрация, вход, запрет действий читателю, создание статьи, уведомления, модерация комментариев, кеш и просмотры.
- Реальный queue:work обработал письмо и broadcast-событие; schedule:run выполнил команду статистики, причём сообщения зафиксированы в локальном журнале.
- Коллекция Postman запущена через Newman на работающем сервере: 15 запросов, 17 утверждений, 0 ошибок.
- Проверка выполнена на PHP 8.4.27; исправление совместимости с PHP 8.5 сохранено. Настоящая доставка SMTP и Pusher WebSocket требует личных ключей и повторной проверки на Mac. Пароли/ключи в архив не включены.
