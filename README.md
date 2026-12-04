### Запустить проект для разработки

```bash
docker compose -f docker-compose.dev.yml up -d
```
----

### Добавить расширение mysqli

1. Добавить php.ini в директорию PHP;
2. В php.ini полностью скопировать содержимое из php.ini-development;
3. Расскоментировать(убрать ;)
```bash
extension_dir = "ext"
```
4. Расскоментировать(убрать ;)
```bash
extension=mysqli
```
---
### Стартовать сервер с переменными окружения
Переменные устанавливаем на процесс в терминале один раз
```bash
export MYSQL_HOST=localhost MYSQL_USER=root MYSQL_ROOT_PASSWORD=secret
```
Запуск сервера PHP
```
php -S localhost:8080 -t public
```

