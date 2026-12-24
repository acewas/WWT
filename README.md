# Run Pandora locally

The website uses PHP and MySQL. These instructions cover local development only.

## Requirements

- PHP 8.3 with the `pdo_mysql`, `fileinfo`, and `mbstring` extensions enabled
- MySQL Server, phpMyAdmin, or the MySQL command-line client

Check PHP and its extensions:

```powershell
php -v
php -m
```

## Set up the database and configuration

1. Create a local MySQL database, for example `pandora_local`.
2. Import [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql) into that database using phpMyAdmin or the MySQL command-line client.
3. In PowerShell, from the project folder, copy the sample configuration and edit it:

   ```powershell
   Copy-Item public_html\config.sample.php public_html\config.local.php
   notepad public_html\config.local.php
   ```

   Set `database_host`, `database_name`, `database_user`, and `database_password` to match your local MySQL setup. Set `site_url` to `http://127.0.0.1:8080`. Keep `config.local.php` private; it is excluded from Git.

## Run the site

From the project folder, start PHP's built-in server:

```powershell
php -S 127.0.0.1:8080 -t public_html public_html\router.php
```

Open [http://127.0.0.1:8080](http://127.0.0.1:8080). Keep the terminal open while using the site; press `Ctrl+C` there to stop the server. You can run the same command in the integrated terminal of your IDE.
