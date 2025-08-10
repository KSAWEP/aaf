This is the final package ready for upload to your PHP hosting.

Admin temporary password (change immediately after first login):
PY*m$41J)dOORH%#JVHm

Instructions:
1. Upload all files to your hosting folder (e.g., public_html/diyara).
2. Ensure data.json is writable by the web server (chmod 664 or 666 if needed).
3. Access admin.php and log in using the temporary password above.
4. After logging in, generate a new password hash on the server and replace $ADMIN_PASSWORD_HASH in config.php.
   To generate a new hash on the server run: php -r "echo password_hash('NewStrongPassword', PASSWORD_DEFAULT).PHP_EOL;"
