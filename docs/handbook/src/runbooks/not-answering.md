# Larder isn't answering

**Symptom:** requests fail with `Connection refused`, or time out.

## 1. Is Larder running?

```bash
docker compose ps app
```

- **No line for `app`, or its state is `exited`:** start it with `docker compose up -d app`, then go to step 3.
- **Its state is `running`:** go to step 2.

## 2. What does its log say?

```bash
docker compose logs --tail 50 app
```

| What the log shows | What to do |
|---|---|
| `Address already in use` | Something else uses port 8000. Stop it, or change the port in `compose.yaml` and tell the household the new address. |
| `No application encryption key has been specified.` | `.env` has no `APP_KEY`. See [Settings](../configuration.md#the-setting-you-must-never-change). |
| `database is locked` | See [Every request fails with "database is locked"](database-locked.md). |

## 3. Check it answers

```bash
curl -s http://localhost:8000/api/locations -H "Accept: application/json"
```

If it answers on the computer Larder runs on, but not from other computers, the problem is the network: check the computer's firewall allows port 8000.
