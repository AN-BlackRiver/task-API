# Tasks API

#### 1. Чтобы я еще реализовал, но не стал т.к для тестового задания было бы избыточно

- `TaskService` с бизнес-логикой
- `TaskRepository` для работы с данными

#### 2. Запуск

- `composer install`
-  переименовать `env.example` в `.env`
- `php artisan key:generate`
- `php artisan migrate --seed` - для загрузки в БД тестовых данных (Нужно подвердить создание базы данных SQLite или создать файл `database.sqlite` в папке database)
- `php artisan serve`

- Коллекция запросов лежит в файле `Tasks.postman_collection.json`


