# Settings

Larder reads its settings from the file `.env`, in the folder you installed it in. `composer setup` creates it from `.env.example`. After you change a setting, restart Larder:

```bash
docker compose restart app
```

## The settings you might change

| Setting | Default | What it does |
|---|---|---|
| `APP_NAME` | `Larder` | The name Larder gives itself, for example in its home page's title. |
| `APP_URL` | `http://localhost:8000` | The address people use to reach Larder. Set it to the address you gave the household. |
| `APP_DEBUG` | `true` | When `true`, an unexpected error shows details of the code. Set it to `false` once Larder works. |
| `APP_ENV` | `local` | Set it to `production` once Larder works. |
| `LOG_LEVEL` | `debug` | How much Larder writes to its log. `warning` keeps the log short. |
| `DB_CONNECTION` | `sqlite` | The kind of database. Leave it as `sqlite`. |

## The setting you must never change

`APP_KEY` is a random secret that `composer setup` makes. Larder doesn't encrypt your pantry with it, but Laravel needs it to start. If you lose `.env`, make a new key:

```bash
docker compose run --rm app php artisan key:generate
```

## Where Larder keeps its data

Everything Larder knows is in one file: `database/database.sqlite`. [Back up and restore](backups.md) explains how to keep a copy.
