# Pandora Deployed Inc

Pandora Deployed Inc provides practical digital and professional services across software, sustainable energy, research, and skills development.

## Services

- Software, web and mobile app testing, DevOps, cloud, data engineering, databases, and AI solutions
- Solar PV design, electrical systems, and battery solutions
- Research, academic writing, editing, and presentation support
- Software engineering, AI, accounts management, and academic writing training

## Technology

- Python and Django
- SQLite for local development; PostgreSQL when configured
- HTML, CSS, JavaScript, and Bootstrap
- Docker and Gunicorn for containerized deployment

## Run locally

Requirements: Python 3.12 or later.

Install dependencies:

```shell
python -m pip install -r requirements.txt
```

Apply database migrations:

```shell
python manage.py migrate
```

Start the development server:

```shell
python manage.py runserver
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

The project uses SQLite by default. To use PostgreSQL, set `POSTGRES_HOST`, `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD`, and optionally `POSTGRES_PORT` in the environment before starting Django.

## Configuration

Set these environment variables for a production deployment:

| Variable | Purpose |
| --- | --- |
| `DJANGO_SECRET_KEY` | Django secret key |
| `DJANGO_DEBUG` | Enable or disable debug mode |
| `DJANGO_ALLOWED_HOSTS` | Comma-separated allowed host names |
| `SITE_NAME` | Public site name (defaults to Pandora Deployed Inc) |
| `SITE_URL` | Canonical site URL |

Email delivery can be configured with `DJANGO_EMAIL_BACKEND`, `EMAIL_HOST`, `EMAIL_PORT`, `EMAIL_USE_TLS`, `EMAIL_HOST_USER`, `EMAIL_HOST_PASSWORD`, `DEFAULT_FROM_EMAIL`, and `CONTACT_TO_EMAIL`. Without an email backend override, emails are printed to the console.

## Deployment

The repository includes a `Dockerfile` for building the Django/Gunicorn image and platform configuration files for Railway and Render. In production, set a unique `DJANGO_SECRET_KEY`, disable debug mode, configure allowed hosts, and use a persistent production database.
