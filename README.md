# Kendra Lynne R. Abellana Portfolio

Laravel portfolio deployed on Vercel. The public pages showcase projects, experience, education, and skills while keeping the pink visual design.

## Features

- GitHub Actions CI runs Laravel tests, fresh SQLite migrations and seeders, Blade compilation, and the Vite production build on pull requests and pushes to `main`.
- Vercel's Git integration provides pull-request previews and deploys `main` to production after merge.
- An optional retrieval-augmented Q&A assistant searches portfolio records and grounds answers in retrieved profile, project, experience, education, and skill data.
- Token-protected JSON CRUD endpoints manage projects, skills, experiences, and education. Production writes stay disabled unless a durable database and admin token are configured.

## Local development

```sh
composer install
npm ci
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
```

Use a local SQLite file or a development database in `.env`. Do not copy production secrets into the repository.

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## RAG assistant

The assistant uses weighted keyword retrieval over the portfolio database, then sends only the retrieved public résumé context and visitor question to an OpenAI-compatible chat-completions endpoint. It does not store chat history. Requests are limited to six per minute and questions are capped at 500 characters. The chat button appears only when `RAG_API_KEY` is set.

Configure these as encrypted Vercel environment variables. Keep the provider key out of GitHub and chat messages.

| Variable | Purpose |
| --- | --- |
| `RAG_API_KEY` | Provider secret |
| `RAG_API_URL` | OpenAI-compatible chat-completions URL |
| `RAG_MODEL` | Provider model name |

## CRUD API

All admin routes require `Authorization: Bearer <PORTFOLIO_ADMIN_TOKEN>`. The token must be at least 32 characters. The supported resources are `projects`, `skills`, `experiences`, and `educations`.

| Method | Path | Operation |
| --- | --- | --- |
| `GET` | `/api/admin/{resource}` | List records |
| `POST` | `/api/admin/{resource}` | Create a record |
| `GET` | `/api/admin/{resource}/{id}` | Read a record |
| `PUT` or `PATCH` | `/api/admin/{resource}/{id}` | Update a record |
| `DELETE` | `/api/admin/{resource}/{id}` | Delete a record |

Production mutations require `PORTFOLIO_MUTATIONS_ENABLED=true` and a persistent MySQL or PostgreSQL connection. The deployed SQLite snapshot is deliberately rejected for writes because serverless container storage is not durable.

## Vercel production setup

The container runs FrankenPHP. `vercel.json` routes requests to `Dockerfile.vercel`, which builds Vite assets and installs PHP with SQLite and PostgreSQL drivers. The existing SQLite snapshot remains available for deployments that have not connected PostgreSQL.

To enable persistent CRUD, connect a hosted PostgreSQL database through the Vercel Marketplace and set `DB_CONNECTION=pgsql`, the pooled runtime connection in `DATABASE_URL` (or `POSTGRES_URL`), `DATABASE_URL_UNPOOLED` for direct schema migrations, `DB_SSLMODE=require`, `DB_AUTO_MIGRATE=true`, and `PORTFOLIO_MUTATIONS_ENABLED=true`. Store both database URLs as sensitive Production environment variables. At container startup, a PostgreSQL advisory lock serializes pending migrations over the direct connection. Portfolio seeders run only when the `profiles` table is empty, so later deployments do not overwrite CRUD edits.

Set `PORTFOLIO_ADMIN_TOKEN` as an encrypted Vercel variable. Add the RAG provider key as `RAG_API_KEY` when you are ready to enable the assistant. The non-secret variable template is `.env.vercel.example`. Never commit `.env` or secret values.
