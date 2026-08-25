.PHONY: up down restart

help:
	@echo "Available commands:"
	@echo "  make up       Start containers"
	@echo "  make down     Stop containers"
	@echo "  make restart  Restart containers"

up:
	docker compose up -d

down:
	docker compose down

restart:
	docker compose restart
