# Dev-Brain

Monorepo: **backend** (Symfony/FrankenPHP) + **frontend** (Vue/Vite) + **services/ExpressJs**.

## Start the stack

```powershell
docker compose up --wait
```

## Services & ports

| Service | URL | Port |
|---------|-----|------|
| Backend API | https://localhost:8000 | 8000 |
| Frontend (Vite) | http://localhost:5173 | 5173 |
| Express microservice | http://localhost:3001 | 3001 |

The root `docker-compose.yaml` defines ALL services. It intentionally avoids `include:` for Windows compatibility.

## Backend

- Built from `backend/Dockerfile` (`docker compose build php`)
- Dev target: `frankenphp_dev` (default). Prod target: `frankenphp_prod`
- Framework: **Symfony 8.0**, FrankenPHP (PHP 8.5)
- Database: **PostgreSQL 16** via Docker service `database`
- **Dev is NOT inside Docker** — edits happen on host, volume-mounted into container
- Run Symfony commands:
  ```powershell
  docker compose exec php php bin/console <command>
  docker compose exec php composer <command>
  ```

### Backend Docker compose files
- `compose.yaml` — base services (php, database)
- `compose.override.yaml` — dev profile (auto-applied, `frankenphp_dev` target, volume mounts)
- `compose.prod.yaml` — prod profile (`frankenphp_prod` target)

To build and run **prod**:
```powershell
docker compose -f compose.yaml -f compose.prod.yaml build --pull --no-cache
docker compose -f compose.yaml -f compose.prod.yaml up --wait
```

The `-f` **order matters**.

### Xdebug (Windows)
Enable step-debugging:
```powershell
set XDEBUG_MODE=develop,debug&& docker compose up --wait&set XDEBUG_MODE=
```

## Frontend

```powershell
cd frontend
npm install
npm run dev
```

Test commands:
- `npm run test:unit` — Vitest unit tests
- `npm run test:e2e` — Playwright e2e (requires browsers: `npx playwright install`)
- `npm run build` — type-check + production build
- `npm run lint` — oxlint + eslint

## API Service (ExpressJs)

Minimal Node 20 service at `services/ExpressJs`. No `src/` directory yet.

## Firewall in `.devcontainer/` (backend)

The backend dev container uses a strict outbound firewall. If a tool (Composer, npm, curl) fails to reach a domain, add it to `.devcontainer/init-firewall.sh` in the `ipset=` dnsmasq line:

```bash
ipset=/github.com/anthropic.com/YOUR_NEW_DOMAIN/allowed-domains
```

Rebuild the Dev Container to apply.

Allowed domains: `github.com`, `anthropic.com`, `registry.npmjs.org`, `packagist.org`, `cdn.jsdelivr.net`, `marketplace.visualstudio.com`, `vscode.blob.core.windows.net`, `update.code.visualstudio.com`

## Key files

| Path | Purpose |
|------|---------|
| `docker-compose.yaml` | Root compose (defines all services) |
| `backend/compose.yaml` | Backend base compose |
| `backend/compose.override.yaml` | Dev overrides (auto-applied) |
| `backend/compose.prod.yaml` | Prod overrides |
| `backend/.devcontainer/init-firewall.sh` | Outbound network allowlist |
| `backend/src/User/` | User entity + CQRS structure |
| `backend/src/Controller/` | API controllers |
| `frontend/src/` | Vue 3 app |
| `tickets/DEV-*.md` | Task specs (Spanish) |