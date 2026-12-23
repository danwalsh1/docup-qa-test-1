# Larder handbook

This handbook is for the person who runs Larder for their household: installing it, keeping its data safe, and getting it going again when it stops. To use Larder, read the *Larder user guide*. To change its code, read the *Larder developer guide*.

## What Larder needs

- **A computer that stays on**, such as a home server or a desktop that's never shut down. Larder needs very little memory or disk.
- **Docker**, with Docker Compose.
- **Your home network.** Larder has no sign-in, so anyone who can reach it can change it.

> **Warning:** Never make Larder reachable from the internet. It has no passwords, by design: it trusts everyone on the network it runs on.

## Where to start

- **Setting Larder up?** [Install Larder](install.md).
- **Planning ahead?** [Back up and restore](backups.md) takes five minutes to set up.
- **Larder has stopped?** Start with [Larder isn't answering](runbooks/not-answering.md).
