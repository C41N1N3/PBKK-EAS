#!/usr/bin/env bash
set -euo pipefail

POD_NAME="pbkk-eas"

if podman pod exists "${POD_NAME}"; then
    echo "Stopping and removing pod ${POD_NAME}..."
    podman pod stop "${POD_NAME}" >/dev/null || true
    podman pod rm -f "${POD_NAME}" >/dev/null
else
    echo "Pod ${POD_NAME} is not present."
fi
