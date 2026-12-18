# Серверная веб-разработка — ЛР 1–12

Логунов Тимур Андреевич, группа 251-3210.

## Запуск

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

Открой http://127.0.0.1:8000. Если .env уже существовал, оставь APP_KEY и данные БД.

Учебный модератор: moderator@example.com / moderator123 (после сидера, только локальная среда). Зарегистрированные пользователи — читатели.

Установи QUEUE_CONNECTION=database и BROADCAST_DRIVER=log (без ключей), CACHE_DRIVER=file и MAIL_MAILER=log в .env. Во втором терминале запусти php artisan queue:work.

## Краткий отчёт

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

## Проверка на защите

1. Открой страницы, JSON и галерею. Покажи пагинацию.
2. Зарегистрируй читателя, войди: /article/create возвращает 403.
3. Войди модератором, создай/измени статью.
4. Читатель добавляет комментарий, модератор принимает или отклоняет, только принятые отображаются.
5. Проверяй письма в storage/logs/laravel.log. Для реального SMTP: MAIL_MAILER=smtp, MAIL_HOST=smtp.mail.ru, MAIL_PORT=465, MAIL_ENCRYPTION=ssl, MAIL_USERNAME, MAIL_PASSWORD (пароль приложения), MAIL_FROM_ADDRESS — адрес своего почтового аккаунта.
6. Покажи выполнение VeryLongJob и NewArticleEvent в queue:work, уведомление читателя в меню и пометку о прочтении. Для реального Pusher задай PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET, PUSHER_APP_CLUSTER=eu, BROADCAST_DRIVER=pusher; VITE_PUSHER_APP_KEY и VITE_PUSHER_APP_CLUSTER должны ссылаться на соответствующие переменные. Выполни php artisan config:clear, npm run build и перезапусти worker.

Проверка: 24 теста, 185 утверждений. Vue/Vite собраны. Настоящая доставка почты и Pusher требует личных ключей. .env не добавлять в Git.
