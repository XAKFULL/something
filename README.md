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
