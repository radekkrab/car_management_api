# Car Management API

RESTful API для управления автомобилями с системой аутентификации и ролевой авторизацией.

## 🚀 Возможности

- **Аутентификация** через Laravel Sanctum tokens
- **Ролевая система** с Spatie Permissions
- **CRUD операции** для автомобилей, марок и моделей
- **Автоматическая фильтрация** данных по правам доступа
- **Валидация** входных данных
- **Пагинация** и фильтрация

## 🛠 Технологии

- **Laravel 12+**
- **Laravel Sanctum** - API аутентификация
- **Spatie Laravel Permission** - система ролей и разрешений
- **MySQL** - база данных
- **Docker** - контейнеризация

## 📦 Установка

### 1. Клонирование репозитория

```bash
git clone <repository-url>
cd car-management-api
```

### 2. Настройка окружения

```bash
cp .env.example .env
```

Отредактируйте `.env` файл:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=car_api
DB_USERNAME=root
DB_PASSWORD=password

SANCTUM_STATEFUL_DOMAINS=localhost
SESSION_DOMAIN=localhost
```

### 3. Установка зависимостей

```bash
composer install
```

### 4. Запуск миграций и сидов

```bash
php artisan migrate --seed
```

### 5. Генерация ключа приложения

```bash
php artisan key:generate
```

### 6. Запуск сервера

```bash
php artisan serve
```

## 🐳 Docker(Sail) установка

### Запуск с Docker(Sail)

```bash
./vendor/bin/sail up -d
```

### Миграции в Docker(Sail)

```bash
./vendor/bin/sail artisan migrate --seed
```

## 👥 Пользователи по умолчанию

После запуска сидов создаются тестовые пользователи:

### Администратор
- **Email:** kostya@mail.ru
- **Пароль:** password
- **Роль:** admin
- **Права:** Полный доступ ко всем операциям

### Обычные пользователи
- **Email:** kolya@mail.ru
- **Пароль:** password
- **Роль:** user

- **Email:** arina@mail.ru
- **Пароль:** password
- **Роль:** user

## 🔐 API Endpoints

### Аутентификация

#### Вход в систему
```http
POST /api/login
Content-Type: application/json

{
    "email": "kostya@mail.ru",
    "password": "password"
}
```

#### Выход из системы
```http
POST /api/logout
Authorization: Bearer <token>
```

#### Получить текущего пользователя
```http
GET /api/user
Authorization: Bearer <token>
```

### Автомобили (Cars)

#### Получить все автомобили
```http
GET /api/cars
Authorization: Bearer <token>
```

#### Создать автомобиль
```http
POST /api/cars
Authorization: Bearer <token>
Content-Type: application/json

{
    "car_brand_id": 1,
    "car_model_id": 1,
    "year": 2020,
    "mileage": 50000,
    "color": "Red"
}
```

#### Получить автомобиль по ID
```http
GET /api/cars/{id}
Authorization: Bearer <token>
```

#### Обновить автомобиль
```http
PUT /api/cars/{id}
Authorization: Bearer <token>
Content-Type: application/json

{
    "year": 2021,
    "mileage": 55000
}
```

#### Удалить автомобиль
```http
DELETE /api/cars/{id}
Authorization: Bearer <token>
```

### Марки автомобилей (Car Brands)

#### Получить все марки
```http
GET /api/car-brands
Authorization: Bearer <token>
```

#### Создать марку
```http
POST /api/car-brands
Authorization: Bearer <token>
Content-Type: application/json

{
    "name": "Toyota"
}
```

### Модели автомобилей (Car Models)

#### Получить модели по марке
```http
GET /api/car-brands/{id}/models
Authorization: Bearer <token>
```

#### Создать модель
```http
POST /api/car-models
Authorization: Bearer <token>
Content-Type: application/json

{
    "name": "Camry",
    "car_brand_id": 1
}
```

## 🛡 Система прав доступа

### Роли
- **admin** - полный доступ ко всем данным
- **user** - доступ только к своим данным

### Разрешения
- `view any cars` - просмотр всех автомобилей (только admin)
- `view cars` - просмотр своих автомобилей
- `create cars` - создание автомобилей
- `edit cars` - редактирование автомобилей
- `delete cars` - удаление автомобилей

## 🗄 Структура базы данных

### Основные таблицы
- `users` - пользователи системы
- `cars` - автомобили
- `car_brands` - марки автомобилей
- `car_models` - модели автомобилей

### Таблицы разрешений (Spatie)
- `permissions` - разрешения
- `roles` - роли
- `model_has_roles` - связи пользователей и ролей
- `role_has_permissions` - связи ролей и разрешений

## 🧪 Тестирование

### Запуск тестов
```bash
php artisan test
```

### Тестовые данные
Сиды автоматически создают:
- 15 марок автомобилей
- 25 моделей автомобилей
- 50 автомобилей
- 3 тестовых пользователя

## 🔧 Команды Artisan

### Очистка кэша разрешений
```bash
php artisan permission:cache-reset
```

### Просмотр маршрутов
```bash
php artisan route:list
```

### Миграции
```bash
php artisan migrate
php artisan migrate:fresh --seed
```

## 📋 Примеры запросов

### Получение токена
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"kostya@mail.ru","password":"password"}'
```

### Получение списка автомобилей
```bash
curl -X GET http://localhost:8000/api/cars \
  -H "Authorization: Bearer <your_token>" \
  -H "Accept: application/json"
```

## 🚨 Ошибки и решения

### Ошибка аутентификации
- Проверьте правильность токена
- Убедитесь, что токен не просрочен

### Ошибка прав доступа
- Проверьте назначенные роли и разрешения
- Используйте пользователя с ролью admin для полного доступа

### Ошибка базы данных
- Проверьте подключение к MySQL
- Запустите миграции: `php artisan migrate`

## 📝 Лицензия

Этот проект является учебным примером.
