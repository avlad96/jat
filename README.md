## Требования

- PHP >= 8.2
- MySQL >= 8.0
- Composer >= 2.x
- Docker & Docker Compose (для локальной разработки с Sail)

## Локальная разработка (с Sail)

1. Клонировать репозиторий:

```
git clone https://github.com/avlad96/jat.git
```

2. Установить зависимости:

```
composer install
```

3. Создать `.env` файл и настроить параметры окружения:

```
cp .env.example .env
```

4. Запустить Sail и собрать контейнеры:

```
./vendor/bin/sail up -d
```

5. Сгенерировать ключ приложения:

```
./vendor/bin/sail artisan key:generate
```

6. Запустить миграции:

```
./vendor/bin/sail artisan migrate
```
