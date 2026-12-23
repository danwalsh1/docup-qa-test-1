# Upgrade Larder

Upgrading downloads the new version of Larder and updates the database to match it. Your pantry is kept.

1. Take a backup, as in [Back up and restore](backups.md). If the upgrade goes wrong, the backup is how you get back.

2. Download the new version:

   ```bash
   git pull
   ```

3. Install its dependencies and update the database:

   ```bash
   docker compose run --rm app composer install --no-dev
   docker compose run --rm app php artisan migrate --force
   ```

4. Restart Larder:

   ```bash
   docker compose restart app
   ```

If Larder doesn't answer afterwards, see [Larder isn't answering](runbooks/not-answering.md). If the database update failed, restore the backup you took in step 1.
