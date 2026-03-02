# Laravel 12 test app

## Запуск через Laravel Sail

1) Установите зависимости PHP и Node внутри контейнера:

```bash
./vendor/bin/sail composer install
./vendor/bin/sail npm install
```

2) Подготовьте окружение, запустите контейнеры и создайте и ключ приложения:

```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

3) Соберите фронтенд:

```bash
npm run build
```

После запуска приложение будет доступно по адресу `http://localhost`.

## Как пользоваться веб-интерфейсом

Перейдите на страницу авторизации и войдите в систему под пользователем с email `testUser@example.com` и паролем `user_password`.
