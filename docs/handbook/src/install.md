# Install Larder

Install Larder on a computer that stays on, and start it. It takes about ten minutes.

## Before you start

- Docker and Docker Compose, installed and running.
- Git, to download Larder.
- Port 8000 free on the computer.

## Download Larder

```bash
git clone <larder-repository-address> larder
cd larder
```

Replace `<larder-repository-address>` with the address of the Larder repository you use.

## Set it up

This one command installs Larder's dependencies, creates its settings file `.env`, creates an empty database, and adds a small example pantry:

```bash
docker compose run --rm app composer setup
```

The example pantry has three locations and five items, so you can try Larder straight away. To start with an empty pantry instead, run this afterwards:

```bash
docker compose run --rm app php artisan migrate:fresh --force
```

## Start Larder

```bash
docker compose up -d app
```

Check it answers:

```bash
curl -s http://localhost:8000/api/locations -H "Accept: application/json"
```

Larder answers with its locations, as JSON. If it doesn't, wait a few seconds and try again: it takes a moment to start.

## Tell the household the address

Other people in the house reach Larder at `http://<computer-name>:8000`, where `<computer-name>` is the name or address of the computer Larder runs on. Give them that address and the *Larder user guide*.

## Next steps

- [Settings](configuration.md): what you can change in `.env`.
- [Back up and restore](backups.md): protect the pantry from a failed disk.
