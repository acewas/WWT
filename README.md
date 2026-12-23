# Pandora Deployed Inc

Pandora Deployed Inc provides practical digital and professional services across software, sustainable energy, research, and skills development.

## Application

The website deployed to InfinityFree is PHP 8.3 with MySQL. The PHP application and its public web root are in [`public_html/`](public_html/); the schema is [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql). The original Django application is retained in the repository as a source for the one-time public-content migration; it is not used by the InfinityFree deployment.

## Deploy to InfinityFree with GitHub Actions

The workflow [`.github/workflows/infinityfree-deploy.yml`](.github/workflows/infinityfree-deploy.yml) runs PHP linting and MySQL-backed route/form smoke tests on pushes to `main` and pull requests. Its deployment job is disabled by default and runs only after validation when the repository variable `INFINITYFREE_DEPLOY_ENABLED` is exactly `true`.

### 1. Prepare InfinityFree

1. Create your InfinityFree account and website, then note the FTP host, FTP username, MySQL hostname, database name, and database username shown in the control panel.
2. Create a MySQL database and import [`database/infinityfree-schema.sql`](database/infinityfree-schema.sql) into it with phpMyAdmin. Do not use the example local database names; InfinityFree supplies account-specific names and hosts.
3. Confirm the FTP web-root directory in the control panel. The workflow defaults to `/htdocs/`; set `INFINITYFREE_FTP_SERVER_DIR` to the exact directory if yours differs.
4. Confirm the FTP protocol and port supported by your account. The workflow defaults to explicit FTPS on port 21. It intentionally does not fall back automatically to unencrypted FTP.

### 2. Add GitHub secrets and variables

In the repository, open **Settings → Secrets and variables → Actions**. Add these **repository secrets**; never put credentials in the repository or in chat:

| Secret | Value |
| --- | --- |
| `INFINITYFREE_FTP_HOST` | FTP server hostname from the hosting control panel |
| `INFINITYFREE_FTP_USERNAME` | FTP username |
| `INFINITYFREE_FTP_PASSWORD` | FTP password |
| `MYSQL_HOST` | MySQL hostname from the hosting control panel |
| `MYSQL_DATABASE` | Full database name |
| `MYSQL_USERNAME` | Database username |
| `MYSQL_PASSWORD` | Database password |
| `INFINITYFREE_ADMIN_SETUP_KEY` | A unique, long random value used once to create the first site administrator |

Add these **repository variables**:

| Variable | Value |
| --- | --- |
| `SITE_URL` | Full public URL, for example `https://pandoradeployed.site.je` |
| `INFINITYFREE_FTP_SERVER_DIR` | FTP web root; defaults to `/htdocs/` |
| `INFINITYFREE_FTP_PROTOCOL` | `ftps` (default), or `ftp` only if you have verified that the host does not support FTPS and accept the security risk |
| `INFINITYFREE_FTP_PORT` | `21` by default; set the port specified by your hosting control panel |
| `INFINITYFREE_DEPLOY_ENABLED` | Set to `true` only after the database, secrets, and FTP settings are ready |

The workflow generates `public_html/config.local.php` from the secrets during deployment. That file is ignored by Git and must not be committed. The deploy job syncs only `public_html/` to the configured web root; it does not delete unrelated server files.

### 3. Deploy and create the administrator

1. Push a change to `main` or run **Actions → Validate and deploy PHP site → Run workflow**. The PHP/MySQL checks run first. With deployment disabled, this validates the code without uploading it.
2. After adding and checking all hosting settings, set `INFINITYFREE_DEPLOY_ENABLED` to `true` and run the workflow again (or push a later change to `main`).
3. Visit `https://your-site/admin/setup`. Enter the one-time setup key, an administrator email, and a password of at least 14 characters. Setup closes after the first administrator is created.
4. Sign in at `/admin/login` and remove the `INFINITYFREE_ADMIN_SETUP_KEY` secret from GitHub. Future deployments will write an empty setup key; the setup endpoint remains closed because the administrator account already exists.

### Import existing public content (optional)

The migration exporter includes only public site content. It deliberately omits administrator accounts, contact messages, job applications, mentorship registrations, newsletter addresses, and private uploads.

With the legacy Django dependencies and database available, run from the repository root:

```shell
python -m pip install -r requirements.txt
python scripts/export_public_content.py > infinityfree-public-content.json
```

Sign in at `/admin/login`, open **Import public content**, and upload `infinityfree-public-content.json`. The importer accepts a bounded JSON export and only writes to its allowlisted public-content tables. The JSON file is ignored by Git; do not publish or commit it. Check image paths afterward and upload any required public images separately.

## Local PHP development

Requirements: PHP 8.3 with `pdo_mysql`, `fileinfo`, and `mbstring`, plus a local MySQL server.

1. Create a local database and import `database/infinityfree-schema.sql`.
2. Copy `public_html/config.sample.php` to `public_html/config.local.php` and set your local database credentials and site URL. Keep the local config out of Git.
3. Start the PHP development server:

   ```shell
   php -S 127.0.0.1:8080 -t public_html public_html/router.php
   ```

4. Open [http://127.0.0.1:8080](http://127.0.0.1:8080).

## Troubleshooting

- **Deployment job is skipped:** verify that `INFINITYFREE_DEPLOY_ENABLED` is exactly `true`, and that the event is a push to `main` or a manual workflow run. Pull requests never deploy.
- **FTP authentication or timeout:** re-check the FTP host, username, password, protocol, port, and web-root directory in the hosting control panel. GitHub Actions runners use outbound connections; some free hosts may restrict external FTP connections.
- **TLS/FTPS handshake failure:** verify the supported protocol and port with InfinityFree. Keep FTPS enabled when available. If only plain FTP is available, set `INFINITYFREE_FTP_PROTOCOL` to `ftp` only after considering that FTP sends credentials and files without transport encryption; use a host with SFTP/FTPS for sensitive production sites.
- **Site returns 503 or a database error:** confirm the schema was imported, then check the exact MySQL host, database name, username, and password. InfinityFree database hostnames are not necessarily `localhost`.
- **Administrator setup page is unavailable:** deploy the generated configuration, verify the database connection, and ensure the administrators table is empty. Setup automatically closes after the first administrator is created.
- **PHP runtime errors:** check the host's PHP error log and verify PHP 8.3 and the `pdo_mysql`, `fileinfo`, and `mbstring` extensions are enabled.
- **Uploads fail:** check PHP upload limits and available storage. CVs and resumes are private and are not intended to be linked publicly.
- **Content import fails:** import the schema first, export with the matching Django models, and check that the JSON file is under the 20 MB upload limit. Re-export rather than editing the JSON manually.

## Security and other hosts

- Use unique, least-privilege hosting and database credentials; keep GitHub secrets private, rotate them if exposed, and never enable deployment from untrusted pull requests.
- Use HTTPS for the public site and FTPS/SFTP for deployments whenever the host supports it. Plain FTP exposes the transferred configuration and credentials to network observers.
- Choose a strong administrator password, keep PHP and dependencies current, review access/error logs, and take regular database backups. The setup key is a one-time bootstrap secret, not an administrator password.
- InfinityFree shared hosting has provider-specific PHP, storage, outbound-connection, and FTP restrictions. For production data or reliable CI/CD, consider a host that offers SFTP/FTPS, supported backups, and clear PHP/MySQL resource limits.
- To use another PHP host, adapt the deploy job's FTP action to that host's documented transfer method and destination directory. For SFTP, use an actively maintained SFTP deployment action and repository secrets; do not reuse FTP settings or assume every host supports the same protocol.
- For a host that runs Django, deploy the original Python application using that host's supported Python runtime and database instead; the InfinityFree PHP workflow does not build or deploy Django.
