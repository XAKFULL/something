module permissions:
```bash
sudo chown -R $(id -u):$(id -g) ~/PROJECTS/lk
```
```bash
./vendor/bin/sail up -d
```

Генерация отдельных OAuth-клиентов:

# Для фронтенда
php artisan passport:client --password --name="Frontend Client" --provider=users

# Для админки
php artisan passport:client --password --name="Admin Client" --provider=administrators

# Запуск всех тестов модуля
php artisan module:test Auth --options="--filter=Auth"

# Запуск только фича-тестов
php artisan module:test Auth --testsuite=Feature

# Запуск с покрытием
php artisan module:test Auth -- --coverage-html coverage
