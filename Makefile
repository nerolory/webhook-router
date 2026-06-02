.PHONY: up down restart build logs shell node-shell test-pkg lint-pkg migrate seed test-app webhook-test

# Docker compose commands
up:
	docker-compose up -d

down:
	docker-compose down

restart:
	docker-compose restart

build:
	docker-compose build

logs:
	docker-compose logs -f

# App shell access
shell:
	docker-compose exec app sh

node-shell:
	docker-compose exec node sh

# Package testing & linting
test-pkg:
	docker-compose exec app sh -c "cd packages/webhook-router && composer test"

lint-pkg:
	docker-compose exec app sh -c "cd packages/webhook-router && composer phpstan"

# Demo shop commands
migrate:
	docker-compose exec app sh -c "cd demo-shop && php artisan migrate"

seed:
	docker-compose exec app sh -c "cd demo-shop && php artisan db:seed"

test-app:
	docker-compose -f docker-compose.test.yml up --build --abort-on-container-exit app-test

webhook-test:
	docker-compose exec webhook-mock sh -c "wget -qO- 'http://127.0.0.1:8081?action=send&provider=stripe'"
