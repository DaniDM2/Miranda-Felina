COMPOSE = docker compose
APP = $(COMPOSE) exec app

.PHONY: up down build sh artisan composer test lint analyse migrate seed

up:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

build:
	$(COMPOSE) build

sh:
	$(APP) bash

artisan:
	$(APP) php artisan $(filter-out $@,$(MAKECMDGOALS))

composer:
	$(APP) composer $(filter-out $@,$(MAKECMDGOALS))

migrate:
	$(APP) php artisan migrate

seed:
	$(APP) php artisan db:seed

test:
	$(APP) php artisan test

lint:
	$(APP) vendor/bin/pint --test

analyse:
	$(APP) vendor/bin/phpstan analyse --memory-limit=1G

frontend:
	$(COMPOSE) --profile frontend up

%:
	@:
