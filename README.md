# Draftly: Multi-User Blog Platform with JWT REST API

TAU-SEN 305: Advanced Web Application Development, Holiday Practical Assignment

| | |
|---|---|
| **Full name** | Akinyele Ritchie |
| **Matric no.** | 24/10MSS072 |
| **PHP** | 8.3.37 |
| **Laravel** | 13.49.0 |
| **Database** | MySQL (XAMPP) |

## Features

**Web app (Blade + Bootstrap 5)**
- Paginated home page of published posts, with search and category filter
- Single post view with comments and likes
- Register, log in and log out
- Create, edit and delete your own posts, with draft/published status
- Add and delete your own comments, with a "Publisher" badge for the post author
- Optional cover image upload, dark/light theme and validation messages

**REST API (`/api/v1`)**
- JWT authentication using `php-open-source-saver/jwt-auth`
- Posts, categories and comments returned through API Resources
- Form Request validation and ownership policies (403 for other users' content)

## Setup

Requirements: PHP 8.3+ with the `zip`, `sodium` and `pdo_mysql` extensions, Composer, and MySQL. An internet connection is needed for the Bootstrap and Google Fonts files.

```bash
git clone https://github.com/AkinyeleRitchie/tau-sen305-holiday-24-10mss072.git
cd tau-sen305-holiday-24-10mss072
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Create a MySQL database named `sen305_blog`, check the `DB_` values in `.env`, then run:

```bash
php artisan migrate --seed
php artisan db:seed --class=TechPostSeeder
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000.

**Test account:** `test@example.com` / `password`

## API endpoints

Send `Accept: application/json` with every request. Protected routes need `Authorization: Bearer <token>`.

| Method | Endpoint | Auth |
|---|---|---|
| POST | `/auth/register` | No |
| POST | `/auth/login` | No |
| GET | `/auth/me` | Yes |
| POST | `/auth/refresh` | Yes |
| POST | `/auth/logout` | Yes |
| GET | `/categories` | No |
| GET | `/categories/{id}` | No |
| GET | `/posts?search=&category=<slug>&page=` | No |
| GET | `/posts/{id}` | No |
| POST | `/posts` | Yes |
| PUT/PATCH | `/posts/{id}` | Owner |
| DELETE | `/posts/{id}` | Owner |
| GET | `/posts/{id}/comments` | No |
| POST | `/posts/{id}/comments` | Yes |
| PUT | `/comments/{id}` | Owner |
| DELETE | `/comments/{id}` | Owner |

Status codes used: 200, 201, 401, 403, 404 and 422.

## API testing and screenshots

- Postman collection: [`docs/api_collection.json`](docs/api_collection.json)
- Screenshots of the web pages and JWT tests: [`screenshots/`](screenshots/)

## Tests

Run `php artisan test` (requires the `pdo_sqlite` extension).
