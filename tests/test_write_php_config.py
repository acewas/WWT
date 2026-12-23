import os
import sys
import tempfile
import unittest
from pathlib import Path
from unittest import mock

sys.path.insert(0, str(Path(__file__).resolve().parents[1] / "scripts"))
import write_php_config


class WritePhpConfigTests(unittest.TestCase):
    def test_setup_key_is_optional_after_initial_admin_setup(self):
        environment = {
            "MYSQL_HOST": "db.example",
            "MYSQL_DATABASE": "pandora",
            "MYSQL_USERNAME": "site_user",
            "MYSQL_PASSWORD": "safe-password",
            "SITE_URL": "https://example.test",
        }
        with tempfile.TemporaryDirectory() as directory:
            output = Path(directory) / "config.local.php"
            with mock.patch.dict(os.environ, environment, clear=True):
                with mock.patch.object(sys, "argv", ["write_php_config.py", str(output)]):
                    write_php_config.main()

            contents = output.read_text(encoding="utf-8")
            self.assertIn("'admin_setup_key' => '',", contents)
            self.assertIn("'database_password' => 'safe-password',", contents)

    def test_php_single_quoted_strings_are_escaped(self):
        environment = {
            "MYSQL_HOST": "db.example",
            "MYSQL_DATABASE": "pandora",
            "MYSQL_USERNAME": "site_user",
            "MYSQL_PASSWORD": "pa\\ss'word",
            "INFINITYFREE_ADMIN_SETUP_KEY": "one-time-key",
            "SITE_URL": "https://example.test",
        }
        with tempfile.TemporaryDirectory() as directory:
            output = Path(directory) / "config.local.php"
            with mock.patch.dict(os.environ, environment, clear=True):
                with mock.patch.object(sys, "argv", ["write_php_config.py", str(output)]):
                    write_php_config.main()

            contents = output.read_text(encoding="utf-8")
            self.assertIn("'database_password' => 'pa\\\\ss\\'word',", contents)


if __name__ == "__main__":
    unittest.main()
