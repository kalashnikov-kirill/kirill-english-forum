# Kirill English — форум английского языка

Учебный проект по дисциплине «Программирование для интернет». Форум написан на PHP и Laravel 12.78.0. Интерфейс работает на Blade, CSS и JavaScript. Laravel UI отвечает за регистрацию и вход, Eloquent связывает модели с базой данных. Панель модератора реализована на Laravel-admin 1.8.19.

## Возможности

Гости могут читать обсуждения, искать по заголовку и тексту темы, выбирать раздел и фильтровать темы без ответов. Список «Новые» показывает закреплённые темы сверху, «Популярные» сортирует по числу видимых ответов и просмотров.

Участники создают и редактируют собственные открытые темы, публикуют ответы, отмечают полезные ответы других участников и сохраняют темы в закладки. В личном кабинете видны их опубликованные темы и ответы. Модератор управляет темами и ответами, закрепляет и закрывает обсуждения, скрывает сообщения, проверяет содержимое базы.

В демонстрационной базе 12 вымышленных участников, 18 тем и 35 ответов. Для демонстрации зарегистрируйте новый аккаунт с вымышленными данными. Участники из примеров не предназначены для входа.

## Переносная сборка для Windows x64

Если в папке есть 00_CHECK.cmd, используйте START_HERE.txt и памятку docs/Forum_Guide.docx. Проверка, запуск и просмотр базы выполняются через 00_CHECK.cmd, 01_START.cmd и 02_DATABASE.cmd. Интернет для показа не требуется. Запускайте проект из отдельной папки, без копирования старой базы образовательного портала.

## Установка из исходников

Для отдельной чистой установки понадобятся PHP 8.2–8.x с mbstring, fileinfo, openssl, PDO, pdo_sqlite, XML, DOM и Composer 2. Для загрузки пакетов нужен интернет. Выполните в каталоге с artisan по очереди

~~~powershell
php tools/init.php
composer install --no-dev --prefer-dist
php artisan migrate --seed
php artisan portal:admin
php tools/check.php
php -S 127.0.0.1:8000 -t public
~~~

Команда init создаёт .env с уникальным ключом и пустой database/database.sqlite. Установка Composer публикует ресурсы админки. Миграции и сидеры создают таблицы, разделы меню и примеры обсуждений. Команда portal:admin создаёт администратора admin и выводит пароль один раз. Для смены пароля выполните `php artisan portal:admin --reset`. При стандартном хранении сеансов в базе это завершит все активные сеансы.

Откройте http://127.0.0.1:8000/ в обычном окне и http://127.0.0.1:8000/admin в приватном. Для остановки нажмите Ctrl+C. При повторном запуске достаточно команды сервера. Для просмотра записей без адресов и текстов используйте `php artisan portal:db` или /admin/database. Имена команд portal:admin и portal:db сохранены для совместимости со старой памяткой.

## Структура

| Компонент | Путь |
| --- | --- |
| Зависимости и версии | composer.json, composer.lock |
| Вход в приложение | public/index.php, bootstrap/app.php, artisan |
| Маршруты | routes/web.php, app/Admin/routes.php |
| Логика обсуждений | app/Http/Controllers/TopicController.php, ReplyController.php |
| Модели | app/Models/Topic.php, Reply.php, User.php |
| Миграции и демонстрационные записи | database/migrations, database/seeders |
| Главная страница и шаблоны | resources/views/home.blade.php, resources/views/topics |
| Стили, шрифт, иллюстрации и скрипты | public/assets |
| Панель модератора | app/Admin/Controllers, resources/views/admin, config/admin.php |
| Схема и проверка | [Схема базы](docs/SCHEMA.md), [Показ форума](docs/DEMO.md) |

## Дополнительная база MySQL или MariaDB

Выполните sql/01_create_database.sql в phpMyAdmin. Включите pdo_mysql и задайте в .env по одному значению DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=kirill_english_forum и свои DB_USERNAME и DB_PASSWORD. Выполните `php artisan config:clear`, `php artisan migrate --seed` и `php artisan portal:admin`. После этого можно выполнить sql/02_demo_topic.sql и проверить новую тему на форуме. Для возврата к SQLite удалите активный DB_DATABASE, укажите DB_CONNECTION=sqlite, выполните config:clear через artisan и перезапустите сервер. У баз отдельные записи и пароли.

## Ресурсы и ограничения

Шрифт Manrope и значки Lucide хранятся локально. Лицензии находятся в public/assets/fonts/LICENSE.txt и public/assets/lucide-license.txt. Аватары созданы с помощью DiceBear Avataaars по работе Pablo Stanley (https://avataaars.com/), допускающей личное и коммерческое использование. Сборка Vite для демонстрации не требуется.

Форум рассчитан на локальную учебную демонстрацию. В унаследованной версии Laravel-admin есть [известная проблема безопасности](https://github.com/advisories/GHSA-g857-47pm-3r32). Не открывайте сервер в интернет. Загружайте в Git только исходники без .env, пароля, рабочей базы, runtime и vendor. Для публикации работающего сервиса потребуется обновить или заменить компонент и отдельно проверить безопасность.
