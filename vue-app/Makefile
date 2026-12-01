all:

dev:
	docker compose -f compose.d/dev.compose.yml --env-file .env.d/.env.dev up -d

dev-down:
	docker compose -f compose.d/dev.compose.yml --env-file .env.d/.env.dev down

prod:
	docker compose -f compose.d/prod.compose.yml --env-file .env.d/.env.prod up -d

prod-down:
	docker compose -f compose.d/prod.compose.yml --env-file .env.d/.env.prod down

