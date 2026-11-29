#!/usr/bin/env bash

set -Eeuo pipefail

PROJECT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

echo "Stopping Heroes Lodge..."

if [[ -f "vendor/bin/sail" ]]; then
    ./vendor/bin/sail down
else
    docker compose down
fi

echo
echo "Heroes Lodge has been stopped."
echo "Your database and local data have been preserved."
