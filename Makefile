all: up

# Create .env from the example if it does not exist yet.
.env:
	cp .env.example .env
	@echo "Created .env from .env.example. Change the passwords in it."

up: .env
	docker compose up --build -d
	@echo "App:   http://localhost:$$(grep '^APP_PORT=' .env | cut -d= -f2)"
	@echo "Mails: http://localhost:$$(grep '^MAILPIT_PORT=' .env | cut -d= -f2)"

down:
	docker compose down

logs:
	docker compose logs -f

# Remove containers, database and uploaded images.
clean:
	docker compose down -v

re: clean up

.PHONY: all up down logs clean re
