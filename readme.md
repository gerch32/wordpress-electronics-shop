# 🛒 Интернет-магазин электроники «ВОЛЬТ» (WordPress + WooCommerce)

Кастомная тема WordPress (`catalog`) на базе Bootstrap 5 и LESS для интернет-магазина техники. В репозитории хранятся **только файлы темы** (`wp-content/themes/catalog/`), `.gitignore` и данный файл.

## 🛠 Локальный запуск проекта

Требуется локальный сервер (Laragon, XAMPP, LocalWP, Docker) с PHP 8.1+, MySQL/MariaDB и Git.

### 1. Развёртывание WordPress и темы
* **Вариант А (в существующий сайт):** перейдите в корень локального сайта, инициализируйте Git и стяните тему:
  ```bash
  git init && git remote add origin https://github.com
  git fetch origin && git checkout -b main origin/main
  ```
* **Вариант Б (с нуля):** клонируйте репозиторий, распакуйте файлы чистого WordPress [ru.wordpress.org](https://wordpress.org) в ту же папку и выполните стандартную установку.

### 2. Активация и плагины
1. Установите и активируйте плагин **WooCommerce** в админке (`/wp-admin/`).
2. В разделе **Внешний вид → Темы** активируйте тему **Catalog**.

### 3. Импорт базы данных и медиафайлов
1. Импортируйте актуальный дамп базы данных (`dump.sql`) через phpMyAdmin.
2. При необходимости обновите адреса сайта в `wp-config.php`:
   ```php
   define('WP_HOME', 'http://electronics-shop.test');
   define('WP_SITEURL', 'http://electronics-shop.test');
   ```
3. Распакуйте архив с изображениями в `wp-content/uploads/`.

### 4. Компиляция стилей
* Стили собираются из `wp-content/themes/catalog/style.less` в `style.css` (например, через расширение Easy LESS в VS Code). В Git коммитьте **оба файла**.

---

## 🤝 Git Workflow (Правила работы в команде)

Прямые пуши в `main` запрещены. Используйте схему **«одна задача — одна ветка»**:

1. Обновите главную ветку:
   ```bash
   git checkout main && git pull origin main
   ```
2. Создайте ветку задачи:
   ```bash
   git checkout -b feature/название-задачи
   ```
3. Зафиксируйте и отправьте изменения:
   ```bash
   git add . && git commit -m "Описание изменений"
   git push -u origin feature/название-задачи
   ```
4. Создайте Pull Request в ветку `main` на GitHub.

## 📦 Синхронизация контента
* **Код** (тема, шаблоны, стили, JS) синхронизируется через Git.
* **База данных** (товары, настройки) передаётся через свежие `.sql`-дампы в командном чате (не коммитятся в репозиторий).
