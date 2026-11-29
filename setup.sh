#!/usr/bin/env bash

set -Eeuo pipefail

# Always run from the project root, regardless of where the script is called.
PROJECT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

COMPOSER_IMAGE="laravelsail/php85-composer:latest"
SAIL="$PROJECT_DIR/vendor/bin/sail"
SETUP_MARKER="$PROJECT_DIR/vendor/.heroes-lodge-setup-complete"

# --------------------------------------------------
# Helpers
# --------------------------------------------------

error() {
    echo
    echo "ERROR: $1"
    exit 1
}

info() {
    echo
    echo "==> $1"
}

# --------------------------------------------------
# Prerequisites
# --------------------------------------------------

command -v docker >/dev/null 2>&1 \
    || error "Docker is not installed or is not available in your terminal."

docker info >/dev/null 2>&1 \
    || error "Docker is not running. Start Docker Desktop or your Docker service and try again."

docker compose version >/dev/null 2>&1 \
    || error "Docker Compose is unavailable. Please install the Docker Compose plugin."

[[ -f "compose.yaml" ]] \
    || error "compose.yaml was not found. Make sure this script is in the project root."

[[ -f "composer.lock" ]] \
    || error "composer.lock was not found."

[[ -f "package-lock.json" ]] \
    || error "package-lock.json was not found."

# --------------------------------------------------
# Environment configuration
# --------------------------------------------------

if [[ ! -f ".env" ]]; then
    info "Creating your local environment file..."
    cp .env.example .env
fi

# --------------------------------------------------
# Install Composer dependencies if necessary
# This bootstrap is needed before Sail itself exists.
# --------------------------------------------------

if [[ ! -f "vendor/autoload.php" || ! -f "vendor/bin/sail" ]]; then
    info "Installing initial Composer dependencies..."

    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -v "$PROJECT_DIR:/var/www/html" \
        -w /var/www/html \
        "$COMPOSER_IMAGE" \
        composer install
fi

[[ -f "$SAIL" ]] \
    || error "Laravel Sail could not be found after Composer installation."

# --------------------------------------------------
# Determine whether this is the first completed setup
# --------------------------------------------------

if [[ -f "$SETUP_MARKER" ]]; then
    FIRST_SETUP=false
    info "Existing installation detected."
else
    FIRST_SETUP=true
    info "First-time setup detected."
fi

# --------------------------------------------------
# Start Docker services
# --------------------------------------------------

info "Starting Docker containers..."
"$SAIL" up -d

# --------------------------------------------------
# Wait for MySQL to become available
# --------------------------------------------------

info "Waiting for MySQL..."

DATABASE_READY=false

for attempt in {1..60}; do
    if docker compose exec -T mysql sh -c \
        'mysqladmin ping -h 127.0.0.1 -uroot -p"$MYSQL_ROOT_PASSWORD" --silent' \
        >/dev/null 2>&1; then
        DATABASE_READY=true
        break
    fi

    sleep 2
done

if [[ "$DATABASE_READY" != true ]]; then
    docker compose logs --tail=50 mysql
    error "MySQL did not become available within 120 seconds."
fi

# --------------------------------------------------
# First-time setup or subsequent synchronisation
# --------------------------------------------------

if [[ "$FIRST_SETUP" == true ]]; then

    info "Checking application key..."

    APP_KEY_VALUE="$(
        sed -n 's/^APP_KEY=//p' .env |
        head -n 1 |
        tr -d '\r' |
        sed 's/^"//; s/"$//'
    )"

    if [[ -z "${APP_KEY_VALUE//[[:space:]]/}" ]]; then
        info "Generating application key..."
        "$SAIL" artisan key:generate
    else
        info "An application key already exists. Keeping it."
    fi

    info "Running initial project setup..."
    "$SAIL" composer setup-sh

    # Only mark setup as complete after all setup commands succeed.
    touch "$SETUP_MARKER"

else

    info "Synchronising the existing project..."
    "$SAIL" composer sync

fi

# --------------------------------------------------
# Start Vite development server
# --------------------------------------------------

info "Starting the Vite development server..."
echo
echo "Heroes Lodge is ready!"
echo "Open http://localhost in your browser."
echo
echo "Keep this terminal open while you are working."
echo "Press Ctrl+C to stop the Vite development server."
echo "Run ./stop.sh when you want to stop Docker as well."
echo

"$SAIL" npm run dev
