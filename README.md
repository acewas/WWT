# Run Pandora locally

The new website is PHP with MySQL. The following steps use Windows PowerShell.

## Requirements

- PHP 8.3 CLI with the `pdo_mysql`, `fileinfo`, and `mbstring` extensions enabled
- MySQL Server, with its command-line client (`mysql`) or phpMyAdmin

Check PHP and the required extensions:

```powershell
php -v
php -m
```

## Prepare the database and configuration

1. Create a local MySQL database, for example `pandora_local`.
2. Import [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql) into that database using phpMyAdmin or the MySQL command-line client.
3. Copy the sample configuration and edit it with your local database credentials:

   ```powershell
   Copy-Item public_html\config.sample.php public_html\config.local.php
   notepad public_html\config.local.php
   ```

   Set `database_host`, `database_name`, `database_user`, and `database_password` to match your local MySQL setup. Set `site_url` to `http://127.0.0.1:8080`. Keep `config.local.php` private; it is excluded from Git.

## Start the local web server

From the project folder, run:

```powershell
php -S 127.0.0.1:8080 -t public_html public_html\router.php
```

Open [http://127.0.0.1:8080](http://127.0.0.1:8080). Keep the terminal open while using the site; press `Ctrl+C` there to stop the server.
