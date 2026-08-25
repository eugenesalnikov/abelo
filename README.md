

migration:
docker compose exec -T php mysql -h mysql -u abelo -psecret --skip-ssl abelo < database/migrations/001_create_tables.sql

seed:
docker compose exec -T php mysql -h mysql -u abelo -psecret --skip-ssl abelo < database/seeds/001_seed_data.sql
