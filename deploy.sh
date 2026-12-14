#!/usr/bin/env sh

set -eu

if [ "$#" -ne 1 ]; then
    echo "Usage: deploy.sh <image>" >&2
    exit 1
fi

IMAGE="$1"
COMPOSE_FILE="${DEPLOY_COMPOSE_FILE:-docker-compose.yml}"
ROLLBACK_IMAGE="shop-laravel:rollback"

if [ ! -f "$COMPOSE_FILE" ]; then
    echo "Missing compose file: $COMPOSE_FILE" >&2
    exit 1
fi

if [ ! -f .env ]; then
    echo "Missing production environment file: .env" >&2
    exit 1
fi

if docker compose -f "$COMPOSE_FILE" images app >/dev/null 2>&1; then
    CURRENT_IMAGE="$(docker compose -f "$COMPOSE_FILE" images -q app)"
    if [ -n "$CURRENT_IMAGE" ]; then
        docker tag "$CURRENT_IMAGE" "$ROLLBACK_IMAGE"
    fi
fi

set_env_image() {
    if grep -q '^APP_IMAGE=' .env; then
        sed -i "s|^APP_IMAGE=.*|APP_IMAGE=$1|" .env
    else
        printf '\nAPP_IMAGE=%s\n' "$1" >> .env
    fi
}

set_env_image "$IMAGE"

if ! docker compose -f "$COMPOSE_FILE" pull app; then
    echo "Could not pull application image." >&2
    exit 1
fi

if ! docker compose -f "$COMPOSE_FILE" up -d --remove-orphans app; then
    echo "Could not start application container." >&2
    exit 1
fi

for _ in $(seq 1 30); do
    HEALTH="$(docker inspect --format '{{if .State.Health}}{{.State.Health.Status}}{{else}}{{.State.Status}}{{end}}' "$(docker compose -f "$COMPOSE_FILE" ps -q app)" 2>/dev/null || true)"
    if [ "$HEALTH" = "healthy" ] || [ "$HEALTH" = "running" ]; then
        echo "Deployment successful."
        exit 0
    fi
    sleep 2
done

echo "New application image failed its health check. Rolling back." >&2
set_env_image "$ROLLBACK_IMAGE"
docker compose -f "$COMPOSE_FILE" up -d --remove-orphans app
exit 1
