# VaultShare CTF Lab

A self-hosted web CTF challenge. One container, one flag — can you get it?

## Run it

```bash
docker compose up --build
```

Then open **http://localhost:8080**

> Requires Docker + Docker Compose.

## Your mission

Get the flag hidden inside the container. There is one linear attack chain — no guessing, no brute force of random things. Everything you need is reachable from the web app.

## Rules

- No modifying the Docker image or source code
- No looking inside the container with `docker exec` (that's cheating)
- Everything must be done through HTTP

Good luck.
