@echo off
docker-compose exec app sh -c 'cd demo-shop && php artisan optimize:clear'
