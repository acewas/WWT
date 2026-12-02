@'
# WasWide Deployed (WWT)

WasWide Deployed builds digital and sustainable engineering solutions.

## Technology
- Python
- Django
- Docker

## Local development

Install dependencies:

    pip install -r requirements.txt

Run database migrations:

    python manage.py migrate

Start the development server:

    python manage.py runserver
'@ | Set-Content -Encoding utf8 README.md