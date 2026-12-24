# Pandora Deployed Inc

The website uses PHP and MySQL. You can host it on InfinityFree without GitHub Actions by uploading it manually.

## Host manually on InfinityFree

### 1. Create the hosting account and database

1. Add `pandoradeployed.site.je` to your InfinityFree account and make sure its hosting account is active.
2. In the InfinityFree control panel, create a MySQL database.
3. Open phpMyAdmin from the database panel, select the new database, choose **Import**, and import [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql).
4. Record the database hostname, database name, username, and password shown by InfinityFree. These are separate from your FTP credentials.

### 2. Create the private site configuration

On Windows, from the project folder, copy the sample configuration and edit it:

```powershell
Copy-Item public_html\config.sample.php public_html\config.local.php
notepad public_html\config.local.php
```

Set `database_host`, `database_name`, `database_user`, and `database_password` to the values from the InfinityFree database panel. Set `site_url` to `https://pandoradeployed.site.je` and replace `admin_setup_key` with a long, unique random value.

`config.local.php` contains credentials. It is excluded from Git; never commit it or share it publicly. Upload it to the hosting folder with the rest of the site. The site's `.htaccess` blocks web access to this configuration file.

### 3. Upload the PHP project

Use the InfinityFree File Manager or an FTP client such as FileZilla:

1. Get the FTP hostname, username, and password from the InfinityFree FTP details. For FileZilla, use port `21` and **Explicit FTP over TLS**.
2. Connect and open the remote `/htdocs/` directory.
3. Upload the **contents** of your local `public_html` folder into `/htdocs/` (not the `public_html` folder itself). Include hidden files such as `.htaccess`; in FileZilla, enable showing hidden files.
4. Confirm `/htdocs/` contains `index.php`, `.htaccess`, `assets/`, `includes/`, `views/`, and `config.local.php`. Do not upload the database dump or the project’s `README.md`.
5. If `/htdocs/index2.html` is present, rename only that file to `index2.html.disabled` so the hosting placeholder no longer takes precedence. Do not delete other hosting files.

### 4. Test the live website

- Open `https://pandoradeployed.site.je/health`; it should return `ok`.
- Open `https://pandoradeployed.site.je/`; it should show the Pandora Deployed Inc site.
- If you still see the InfinityFree welcome page, refresh the File Manager listing and verify the files are directly inside the domain's `/htdocs/` folder. Confirm `index.php` is present and `index2.html` has been renamed; then try a private browser window.
- If the app reports that it is not configured or cannot connect to the database, recheck `config.local.php` against the database details in the control panel. Do not put database credentials into a public issue or chat.

### 5. Set up the administrator

After the site and database are working, open `https://pandoradeployed.site.je/admin/setup` and create the first administrator using the `admin_setup_key` from `config.local.php`. The setup page disables itself after the account is created. Then remove or blank the setup key in `config.local.php` and upload the updated file.

## Run Pandora locally

For local development, use PHP 8.3 with the `pdo_mysql`, `fileinfo`, and `mbstring` extensions enabled, plus MySQL Server.

1. Create a local database, for example `pandora_local`.
2. Import [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql) using phpMyAdmin or the MySQL command-line client.
3. Copy `public_html\config.sample.php` to `public_html\config.local.php`. Set the database values for your local MySQL setup and set `site_url` to `http://127.0.0.1:8080`.
4. From the project folder, start PHP's built-in server:

   ```powershell
   php -S 127.0.0.1:8080 -t public_html public_html\router.php
   ```

Open [http://127.0.0.1:8080](http://127.0.0.1:8080). Keep the terminal open while using the site; press `Ctrl+C` there to stop the server.
