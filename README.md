# Employee Request System

## Описание проекта

Данное приложение представляет собой систему учёта заявок сотрудников.

На текущем этапе реализована архитектура базы данных, модели, связи между сущностями, миграции, фабрики и заполнение базы тестовыми данными.

Проект разработан на Laravel и построен с использованием Eloquent ORM.

---

# Используемые технологии

- PHP 8.4
- Laravel 13
- MySQL 8
- Eloquent ORM
- Composer
- Faker
- Laravel Factories
- Laravel Seeders

---

# Структура базы данных

Проект состоит из пяти основных таблиц.

## departments

Хранит список подразделений компании.

Пример:

| id  | name            |
| --- | --------------- |
| 1   | IT              |
| 2   | Human Resources |

Связь:

Одной записи из таблицы **departments** могут соответствовать несколько сотрудников из таблицы **employees**.

```
departments.id
        │
        ▼
employees.department_id
```

---

## positions

Хранит список должностей сотрудников.

Пример:

| id  | name      |
| --- | --------- |
| 1   | Developer |
| 2   | Manager   |

Связь:

Одной записи из таблицы **positions** могут соответствовать несколько сотрудников из таблицы **employees**.

```
positions.id
        │
        ▼
employees.position_id
```

---

## employees

Хранит сотрудников компании.

Основные поля:

- full_name
- department_id
- position_id

Связи:

Каждый сотрудник принадлежит одному подразделению.

```
employees.department_id
        │
        ▼
departments.id
```

Каждый сотрудник занимает одну должность.

```
employees.position_id
        │
        ▼
positions.id
```

Один сотрудник может создать много заявок.

```
employees.id
        │
        ▼
employee_requests.author_id
```

Один сотрудник также может быть назначен исполнителем большого количества заявок.

```
employees.id
        │
        ▼
employee_requests.assignee_id
```

---

## request_statuses

Хранит возможные статусы заявки.

На данный момент используются:

- New
- In Progress
- Completed

Связь:

Один статус может использоваться многими заявками.

```
request_statuses.id
        │
        ▼
employee_requests.status_id
```

---

## employee_requests

Хранит сами заявки сотрудников.

Основные поля:

- number
- author_id
- assignee_id
- description
- deadline
- status_id

Каждая запись в таблице представляет одну отдельную заявку сотрудника.

```
employee_requests

Request #1
Request #2
Request #3
...
```

Каждая заявка:

- создана одним сотрудником;
- назначена одному сотруднику;
- имеет один текущий статус.

# Как работают Migration, Model, Factory и Seeder

Во время разработки каждая часть Laravel отвечает только за свою задачу.

## 1. Migration

**Назначение**

Создаёт структуру таблиц базы данных.

Например:

```php
$table->foreignId('department_id')->constrained();
```

После выполнения миграции в базе данных создаётся внешний ключ:

```text
employees.department_id
        │
        ▼
departments.id
```

Важно понимать:

**Migration создаёт структуру базы данных, но не вставляет данные.**

---

## 2. Model

**Назначение**

Сообщает Laravel, как использовать уже существующие связи базы данных.

Например:

```php
public function department()
{
    return $this->belongsTo(Department::class);
}
```

Laravel автоматически понимает, что необходимо использовать:

```text
employees.department_id
        │
        ▼
departments.id
```

Важно понимать:

**Model не создаёт таблицы и не создаёт внешний ключ.**

Он использует связь, которая уже была создана Migration.

---

## 3. Factory

**Назначение**

Описывает, как должна выглядеть **одна** тестовая запись.

Например, EmployeeFactory создаёт одного сотрудника:

```text
Employee

full_name = Иван Иванов
department_id = 2
position_id = 4
```

Factory **не сохраняет запись в базу данных**.

Он только генерирует данные.

---

## 4. Seeder

**Назначение**

Определяет, сколько записей необходимо создать.

Например:

```php
Employee::factory()
    ->count(1000)
    ->create();
```

означает:

```text
Использовать EmployeeFactory
            │
            ▼
Сгенерировать 1000 сотрудников
            │
            ▼
Сохранить их в таблицу employees
```

Seeder использует Factory столько раз, сколько указано в `count()`.

---

# Полный процесс создания тестовых данных

```text
Migration
        │
        ▼
Создаёт таблицы базы данных

        │
        ▼

Model
        │
        ▼
Описывает связи между таблицами

        │
        ▼

Factory
        │
        ▼
Генерирует одну тестовую запись

        │
        ▼

Seeder
        │
        ▼
Определяет количество создаваемых записей

        │
        ▼

MySQL
        │
        ▼
Сохраняет записи в таблицах
```

---

# Реализовано

- Создан Laravel-проект.
- Спроектирована структура базы данных.
- Реализованы миграции.
- Настроены внешние ключи.
- Реализованы связи Eloquent между моделями.
- Созданы Factory для генерации тестовых данных.
- Созданы Seeder для заполнения базы данных.
- Реализована генерация тестовых сотрудников.
- Реализована генерация тестовых заявок.

---

# Запуск проекта

## Основные команды проекта

### Проверка версий

```bash
composer --version
```

Проверить установленную версию Composer.

```bash
php --version
```

Проверить установленную версию PHP.

```bash
node -v
npm -v
```

Проверить версии Node.js и npm.

```bash
git --version
```

Проверить установленную версию Git.

```bash
/Applications/MAMP/Library/bin/mysql80/bin/mysql --version
```

Проверить версию MySQL, используемую MAMP.

---

### Запуск проекта

```bash
php artisan serve
```

Запустить встроенный веб-сервер Laravel.

---

### Работа с базой данных

```bash
php artisan migrate
```

Создать таблицы в базе данных на основе всех миграций проекта.

```bash
php artisan migrate:fresh --seed
```

Удалить все существующие таблицы, создать их заново и заполнить тестовыми данными.

---

### Генерация файлов Laravel

```bash
php artisan make:model Employee -m
```

Создать модель Employee и одновременно создать миграцию.

```bash
php artisan make:factory EmployeeFactory --model=Employee
```

Создать фабрику для генерации тестовых сотрудников.

```bash
php artisan make:seeder EmployeeSeeder
```

Создать сидер для заполнения таблицы employees.
