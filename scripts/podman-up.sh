#!/usr/bin/env bash
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
EAS_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
APP_DIR="${EAS_DIR}/01_SOURCE_CODE/foodorder"
POD_NAME="pbkk-eas"
PHP_IMAGE="localhost/pbkk-w9-php:8.3"
MYSQL_IMAGE="docker.io/library/mysql:8.4"
MYSQL_VOLUME="pbkk-eas-mysql-data"
MYSQL_CTR="pbkk-eas-mysql"
APP_CTR="pbkk-eas-app"
HOST_PORT="${FOODORDER_PORT:-8087}"
MYSQL_HOST_PORT="${FOODORDER_MYSQL_PORT:-3311}"

if ! podman image exists "${PHP_IMAGE}"; then
    if podman image exists "pbkk-w9-php:8.3"; then
        PHP_IMAGE="pbkk-w9-php:8.3"
    else
        echo "ERROR: Image ${PHP_IMAGE} tidak ditemukan." >&2
        exit 1
    fi
fi

if ! podman volume exists "${MYSQL_VOLUME}"; then
    podman volume create "${MYSQL_VOLUME}" >/dev/null
fi

if ! podman pod exists "${POD_NAME}"; then
    echo "[1/5] Creating Podman pod ${POD_NAME} (HTTP ${HOST_PORT}, MySQL ${MYSQL_HOST_PORT})..."
    podman pod create \
        --name "${POD_NAME}" \
        -p "127.0.0.1:${HOST_PORT}:8087" \
        -p "127.0.0.1:${MYSQL_HOST_PORT}:3306" >/dev/null
fi

if ! podman container exists "${MYSQL_CTR}"; then
    echo "[2/5] Starting MySQL 8.4 container..."
    podman run -d \
        --pod "${POD_NAME}" \
        --name "${MYSQL_CTR}" \
        -e MYSQL_ROOT_PASSWORD=RootFoodOrder2026! \
        -e MYSQL_DATABASE=foodorder \
        -e MYSQL_USER=foodorder_app \
        -e MYSQL_PASSWORD=FoodOrderApp2026! \
        -v "${MYSQL_VOLUME}:/var/lib/mysql" \
        -v "${EAS_DIR}/docker/mysql/init.sql:/docker-entrypoint-initdb.d/01-init.sql:ro" \
        "${MYSQL_IMAGE}" >/dev/null
else
    podman start "${MYSQL_CTR}" >/dev/null
fi

echo "Waiting for MySQL 8.4 readiness..."
for i in $(seq 1 45); do
    if podman exec "${MYSQL_CTR}" mysqladmin ping -h 127.0.0.1 -u root -pRootFoodOrder2026! --silent >/dev/null 2>&1; then
        break
    fi
    if [ "$i" -eq 45 ]; then
        echo "ERROR: MySQL did not become ready in time." >&2
        exit 1
    fi
    sleep 2
done

podman exec -i "${MYSQL_CTR}" mysql -h 127.0.0.1 -u root -pRootFoodOrder2026! < "${EAS_DIR}/docker/mysql/init.sql"

if [ ! -f "${APP_DIR}/.env" ]; then
    cp "${APP_DIR}/.env.example" "${APP_DIR}/.env"
fi

mkdir -p "${APP_DIR}/writable/uploads/menus" "${APP_DIR}/writable/uploads/avatars" "${APP_DIR}/writable/cache" "${APP_DIR}/writable/logs" "${APP_DIR}/writable/session"
chmod -R a+rwX "${APP_DIR}/writable"

echo "[3/5] Validating Composer autoload..."
podman run --rm --pod "${POD_NAME}" \
    -v "${EAS_DIR}:/workspace" \
    -w /workspace/01_SOURCE_CODE/foodorder \
    "${PHP_IMAGE}" \
    composer validate --no-check-publish

echo "[4/5] Running CodeIgniter migrations & FoodOrderSeeder..."
podman run --rm --pod "${POD_NAME}" \
    -v "${EAS_DIR}:/workspace" \
    -w /workspace/01_SOURCE_CODE/foodorder \
    "${PHP_IMAGE}" \
    bash -c 'php spark migrate --all --no-interaction && php spark db:seed FoodOrderSeeder'

if podman container exists "${APP_CTR}"; then
    podman rm -f "${APP_CTR}" >/dev/null
fi

echo "[5/5] Starting FOODORDER on http://localhost:${HOST_PORT}/ ..."
podman run -d \
    --pod "${POD_NAME}" \
    --name "${APP_CTR}" \
    -v "${EAS_DIR}:/workspace" \
    -w /workspace/01_SOURCE_CODE/foodorder \
    "${PHP_IMAGE}" \
    php -d upload_max_filesize=4M -d post_max_size=12M spark serve --host 0.0.0.0 --port "${HOST_PORT}" >/dev/null

for i in $(seq 1 30); do
    if curl --noproxy '*' -sf "http://127.0.0.1:${HOST_PORT}/" >/dev/null 2>&1; then
        echo "FOODORDER running at http://localhost:${HOST_PORT}/ (MySQL on 127.0.0.1:${MYSQL_HOST_PORT})."
        podman ps --pod --filter "pod=${POD_NAME}"
        exit 0
    fi
    sleep 1
done

echo "ERROR: FOODORDER failed to respond on http://127.0.0.1:${HOST_PORT}/" >&2
podman logs "${APP_CTR}" >&2 || true
exit 1
