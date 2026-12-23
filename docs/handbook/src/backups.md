# Back up and restore

Larder keeps the whole pantry in one file, `database/database.sqlite`. A backup is a copy of that file, taken while Larder is stopped so the copy is complete.

## Take a backup

1. Stop Larder:

   ```bash
   docker compose stop app
   ```

2. Copy the database, with the date in the copy's name:

   ```bash
   cp database/database.sqlite "backups/larder-$(date +%F).sqlite"
   ```

   Make the `backups` folder first with `mkdir -p backups`. Better still, copy to another disk or another computer.

3. Start Larder again:

   ```bash
   docker compose start app
   ```

Larder is unavailable for a second or two while you copy the file.

## Restore a backup

> **Warning:** Restoring replaces the whole pantry with the backup. Everything added or changed since the backup was taken is lost.

1. Stop Larder:

   ```bash
   docker compose stop app
   ```

2. Copy the backup over the database. This restores the backup from 20 December 2026:

   ```bash
   cp backups/larder-2026-12-20.sqlite database/database.sqlite
   ```

3. Start Larder again:

   ```bash
   docker compose start app
   ```

Check it worked by listing the locations, as in [Install Larder](install.md#start-larder).
