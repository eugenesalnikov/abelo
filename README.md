# Blog (test assignment)

Простой блог на чистом PHP + Smarty + MySQL.

## Stack

- PHP 8.5
- Smarty
- MySQL
- Docker / Docker Compose
- SCSS

## Requirements

- Docker
- Docker Compose

## Quick start

```bash
docker compose up -d --build
docker compose exec php composer install
```

Скопировать файл
```bash
.env.example
```
в 
```bash
.env
```

Применить миграции:
```bash
docker compose exec -T php mysql -h mysql -u abelo -psecret --skip-ssl abelo < database/migrations/001_create_tables.sql
```

Заполнить демо-данными:
```bash
docker compose exec -T php mysql -h mysql -u abelo -psecret --skip-ssl abelo < database/seeds/001_seed_data.sql
```

Открыть в браузере: 

```bash
http://localhost:8080
```

## Features

- Главная: категории с 3 последними постами
- Страница категории: список постов, сортировка, пагинация
- Страница поста: содержимое + похожие посты
- Счётчик просмотров

## Самостоятельная реализация
- Модели
- Репозитории
- Контроллеры
- Контейнер DI, роутер
- Шаблоны
- SQL-команды

## AI usage
- Помощь по структуре проекта
- Подсказки по Docker / MySQL / Smarty
- Ревью кода и формулировок README



## Project structure
```bash
config/
database/
public/
src/
templates/
assets/scss/
```
