#!/usr/bin/env python3
"""Generate the deployment-only PHP config from GitHub Actions secrets."""

import os
import sys
from pathlib import Path


def php_string(value: str) -> str:
    return "'" + value.replace("\\", "\\\\").replace("'", "\\'") + "'"


def main() -> None:
    if len(sys.argv) != 2:
        raise SystemExit("Usage: write_php_config.py OUTPUT_PATH")

    fields = {
        "database_host": "MYSQL_HOST",
        "database_name": "MYSQL_DATABASE",
        "database_user": "MYSQL_USERNAME",
        "database_password": "MYSQL_PASSWORD",
        "admin_setup_key": "INFINITYFREE_ADMIN_SETUP_KEY",
        "site_url": "SITE_URL",
    }
    values = {}
    required_fields = set(fields) - {"admin_setup_key"}
    missing = []
    for field, secret in fields.items():
        value = os.environ.get(secret, "")
        if field in required_fields and not value.strip():
            missing.append(secret)
        values[field] = value
    if missing:
        raise SystemExit("Missing required GitHub Actions secrets: " + ", ".join(missing))

    contents = "<?php\n\nreturn [\n"
    contents += "".join(
        f"    {php_string(field)} => {php_string(value)},\n"
        for field, value in values.items()
    )
    contents += "];\n"

    output = Path(sys.argv[1])
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text(contents, encoding="utf-8")
    output.chmod(0o600)


if __name__ == "__main__":
    main()
