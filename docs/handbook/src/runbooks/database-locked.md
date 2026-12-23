# Every request fails with "database is locked"

**Symptom:** Larder answers `500`, and its log says `database is locked`.

**Cause:** something else has the database file open and is writing to it. Usually it's a backup copying the file while Larder runs, or a second Larder started from the same folder.

## Fix it

1. Stop Larder:

   ```bash
   docker compose stop app
   ```

2. Find and stop anything else using `database/database.sqlite`: a backup still running, or another `docker compose up` in a second terminal.

3. Start Larder again:

   ```bash
   docker compose start app
   ```

## Stop it happening again

Take backups only while Larder is stopped, as in [Back up and restore](../backups.md).
