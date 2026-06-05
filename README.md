# Symfony Blog — Docker

A learning project built with Symfony 8, FrankenPHP, and PostgreSQL 18, all running in Docker. It covers core Symfony concepts: entities, repositories, services, DTOs, authentication, fixtures, API endpoints, and Twig templates.

## Stack

| Layer | Technology |
|---|---|
| PHP | 8.5 via FrankenPHP |
| Framework | Symfony 8 |
| Database | PostgreSQL 18 |
| Web server | Caddy (built into FrankenPHP) |
| Containerisation | Docker Compose |

## Requirements

- Docker + Docker Compose
- No local PHP or Postgres needed — everything runs in containers

## Setup

```bash
# 1. Clone the repo
git clone <repo-url>
cd symfony-docker

# 2. Copy the environment file and adjust values
cp .env.example .env

# 3. Build and start containers
docker compose up --wait

# 4. Run migrations
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction

# 5. (Optional) Load seed data — 3 authors, 7 categories, 1000 posts
docker compose exec php php bin/console doctrine:fixtures:load --no-interaction
```

The app will be available at `https://localhost:8443`.
> The self-signed certificate will trigger a browser warning — accept it to proceed.

## Test accounts (after loading fixtures)

| Email | Password | Posts |
|---|---|---|
| alice@blog.com | password | ~333 |
| bob@blog.com | password | ~333 |
| carol@blog.com | password | ~333 |

## Web pages

| URL | Description |
|---|---|
| `/blog` | Post list with search, author filter, pagination |
| `/blog/{slug}` | Single post — edit button shown to the author |
| `/blog/create` | Create a post (login required) |
| `/blog/{slug}/edit` | Edit a post (author only) |
| `/authors` | Author list with search and post counts |
| `/authors/{id}` | Author profile with their posts |
| `/login` | Login |
| `/register` | Register |
| `/logout` | Logout |

## API endpoints

All responses follow the shape `{ data: [...], meta: { total, page, per_page, last_page } }`.

### Posts

```
GET /api/posts
```

Query params:

| Param | Description | Example |
|---|---|---|
| `page` | Page number | `1` |
| `per_page` | Items per page (max 100) | `10` |
| `search` | Search in title and content | `symfony` |
| `category` | Filter by category slug | `technology` |
| `author` | Filter by author name | `alice` |
| `date_from` | Filter by date (inclusive) | `2024-01-01` |
| `date_to` | Filter by date (inclusive) | `2024-12-31` |
| `sort` | Sort field: `created_at` or `title` | `title` |
| `order` | Sort direction: `asc` or `desc` | `asc` |

```
GET /api/posts/{id}
```

### Categories

```
GET /api/categories?page=1&per_page=10
```

### Authors

```
GET /api/authors?search=alice&page=1&per_page=10
GET /api/authors/{id}
GET /api/authors/{id}/posts?page=1&per_page=10
```

## Useful commands

```bash
# Run migrations
docker compose exec php php bin/console doctrine:migrations:migrate

# Generate a migration after entity changes
docker compose exec php php bin/console make:migration

# Reload fixtures (wipes the database)
docker compose exec php php bin/console doctrine:fixtures:load --no-interaction

# Create a new entity interactively
docker compose exec php php bin/console make:entity

# Fetch currency rates (Romania, Hungary, Poland)
docker compose exec php php bin/console app:fetch-currency-rates

# Clear cache
docker compose exec php php bin/console cache:clear

# List all routes
docker compose exec php php bin/console debug:router
```

## Project structure

```
src/
├── Command/          # Console commands (e.g. fetch currency rates)
├── Controller/
│   ├── Api/          # JSON API controllers
│   └── ...           # Web (Twig) controllers
├── Dto/Blog/         # Query DTOs (PostQueryDto, AuthorQueryDto)
├── Entity/           # Doctrine entities (Post, Category, User, Country, Currency)
├── Enums/            # Backed enums (PostSortField, PostSortOrder, PostFilters)
├── Repository/       # Doctrine repositories with paginated queries
├── Service/
│   ├── Blog/         # PostService, AuthorService, PostSerializer, AuthorSerializer
│   └── NationalBank/ # NbRomaniaService, NbHungaryService, NbPolandService
└── DataFixtures/     # Seed data
templates/
├── auth/             # Login, register
├── blog/             # Index, show, create, edit, widget partials
└── author/           # Index, show
```
