#!/usr/bin/env sh

set -eu

if [ "$#" -ne 1 ]; then
    echo "Usage: deploy.sh <image>" >&2
    exit 1
fi

IMAGE="$1"
COMPOSE_FILE="${DEPLOY_COMPOSE_FILE:-docker-compose.yml}"
ROLLBACK_IMAGE="shop-laravel:rollback"
ROLLBACK_AVAILABLE=0

if [ ! -f "$COMPOSE_FILE" ]; then
    echo "Missing compose file: $COMPOSE_FILE" >&2
    exit 1
fi

if [ ! -f .env ]; then
    echo "Missing production environment file: .env" >&2
    exit 1
fi

for REQUIRED_ENV in DB_PASSWORD DB_ROOT_PASSWORD; do
    if ! grep -Eq "^${REQUIRED_ENV}=.+$" .env; then
        echo "Missing required production variable: ${REQUIRED_ENV}" >&2
        exit 1
    fi
done

if ! docker compose -f "$COMPOSE_FILE" config --quiet; then
    echo "docker-compose.yml configuration is invalid." >&2
    exit 1
fi

CURRENT_CONTAINER="$(docker compose -f "$COMPOSE_FILE" ps --status running -q app)"
if [ -n "$CURRENT_CONTAINER" ]; then
    CURRENT_HEALTH="$(docker inspect --format '{{if .State.Health}}{{.State.Health.Status}}{{else}}none{{end}}' "$CURRENT_CONTAINER" 2>/dev/null || true)"
    if [ "$CURRENT_HEALTH" = "healthy" ]; then
        CURRENT_IMAGE="$(docker inspect --format '{{.Image}}' "$CURRENT_CONTAINER")"
        docker tag "$CURRENT_IMAGE" "$ROLLBACK_IMAGE"
        ROLLBACK_AVAILABLE=1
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

if command -v timeout >/dev/null 2>&1; then
    PULL_RESULT=0
    timeout 10m docker compose -f "$COMPOSE_FILE" pull app || PULL_RESULT=$?
else
    PULL_RESULT=0
    docker compose -f "$COMPOSE_FILE" pull app || PULL_RESULT=$?
fi
if [ "$PULL_RESULT" -ne 0 ]; then
    echo "Could not pull application image (exit $PULL_RESULT)." >&2
    exit 1
fi

if ! docker compose -f "$COMPOSE_FILE" up -d --no-build --remove-orphans app; then
    echo "Could not start application container." >&2
    docker compose -f "$COMPOSE_FILE" logs --tail=100 app >&2 || true
    exit 1
fi

for _ in $(seq 1 60); do
    APP_CONTAINER="$(docker compose -f "$COMPOSE_FILE" ps -q app)"
    if [ -z "$APP_CONTAINER" ]; then
        sleep 2
        continue
    fi

    HEALTH="$(docker inspect --format '{{if .State.Health}}{{.State.Health.Status}}{{else}}none{{end}}' "$APP_CONTAINER" 2>/dev/null || true)"
    if [ "$HEALTH" = "healthy" ]; then
        echo "Deployment successful."
        exit 0
    fi
    sleep 2
done

echo "New application image failed its health check. Rolling back." >&2
docker compose -f "$COMPOSE_FILE" logs --tail=100 app >&2 || true
if [ "$ROLLBACK_AVAILABLE" -ne 1 ]; then
    echo "No healthy previous application image is available for rollback." >&2
    docker compose -f "$COMPOSE_FILE" stop app >/dev/null 2>&1 || true
    exit 1
fi

set_env_image "$ROLLBACK_IMAGE"
if ! docker compose -f "$COMPOSE_FILE" up -d --no-build --remove-orphans app; then
    echo "Rollback could not start the previous application container." >&2
    exit 1
fi

for _ in $(seq 1 15); do
    APP_CONTAINER="$(docker compose -f "$COMPOSE_FILE" ps -q app)"
    if [ -n "$APP_CONTAINER" ]; then
        HEALTH="$(docker inspect --format '{{if .State.Health}}{{.State.Health.Status}}{{else}}none{{end}}' "$APP_CONTAINER" 2>/dev/null || true)"
        if [ "$HEALTH" = "healthy" ]; then
            echo "Rollback successful."
            exit 1
        fi
    fi
    sleep 2
done

echo "Rollback container did not become healthy." >&2
exit 1
