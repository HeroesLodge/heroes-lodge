# Heroes Lodge

Heroes Lodge is a community-driven project built with Laravel. This repository contains the application and its local development environment.

This guide explains how to get the project running locally, whether you're an experienced developer or completely new to web development.

## Getting started

There are two ways to run Heroes Lodge:

1. **Automatic setup:** Recommended for contributors who just want to get the project running.
2. **Manual setup:** For developers who prefer to manage Laravel Sail and its commands themselves.

You do not need to install PHP, Composer, Node.js, or MySQL on your computer. The development environment runs inside Docker.

## Requirements

You will need:

- Git
- Docker Desktop or Docker Engine with Docker Compose
- A terminal

### Windows users

Heroes Lodge should be run through **WSL2 (Ubuntu)**, not directly through PowerShell or Command Prompt.

1. Install WSL2 and an Ubuntu distribution.
2. Install Docker Desktop.
3. Enable WSL integration for your Ubuntu distribution in Docker Desktop settings.
4. Open your Ubuntu terminal.
5. Clone and run the project from inside the Linux filesystem, for example `~/code/heroes-lodge`.

Avoid placing the project in `/mnt/c/` if possible. Keeping it inside the WSL filesystem generally provides better performance and fewer file-permission problems.

### macOS and Linux users

Use your regular terminal. Make sure Docker is installed and running, and that Docker Compose is available.

## Automatic setup (recommended)

The automatic setup script handles the installation and startup process for you.

### First-time setup

Clone the repository:

```bash
git clone https://github.com/FreyIsFound/heroes-lodge.git
cd heroes-lodge
```

Run the setup script: 

```bash
./setup.sh
```

The script will automatically:

1. Create your local `.env` file from `.env.example`, if one does not already exist.
2. Install the required Composer dependencies.
3. Start the Docker containers.
4. Wait for the MySQL database to become available.
5. Generate an application key if one does not already exist.
6. Run the initial Laravel setup and database migrations.
7. Create the configured development admin accounts if they do not already exist.
8. Install frontend dependencies and build the frontend.
9. Start the Vite development server.

Once everything is ready, open:

**http://localhost**

Keep the terminal open while working on the project.

### Starting the project again

After the initial setup, you only need to run:

```bash
./setup.sh
```

The script detects that the project has already been set up and runs the synchronisation process instead.

This synchronises Composer and frontend dependencies, applies pending database migrations, runs the seeders, builds the frontend, and starts the development server.

Your existing `.env`, application key, admin accounts, and database data are preserved.

### Stopping the project

When you're finished working, run:

```bash
./stop.sh
```

This stops the Docker containers without deleting your database or other persistent data.

You can also press `Ctrl+C` in the setup terminal to stop the Vite development server. The Docker containers will remain running until you execute `./stop.sh`.

## Manual setup

If you prefer to manage the development environment yourself, you can use Laravel Sail directly.

### First-time setup

Clone the repository and enter its directory:

```bash
git clone <repository-url>
cd heroes-lodge
```

Create your environment file:

```bash
cp .env.example .env
```

Install Composer dependencies using the PHP 8.5 Composer image:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install
```

Start the Docker environment:

```bash
./vendor/bin/sail up -d
```

Wait for the MySQL container to become healthy before continuing.

Generate the application key:

```bash
./vendor/bin/sail artisan key:generate
```

Run the initial setup:

```bash
./vendor/bin/sail composer setup
```

Start the Vite development server:

```bash
./vendor/bin/sail npm run dev
```

Open **http://localhost** in your browser.

### Subsequent runs

Start Docker:

```bash
./vendor/bin/sail up -d
```

Wait for MySQL to become available, then synchronise the project:

```bash
./vendor/bin/sail composer sync
```

Start Vite:

```bash
./vendor/bin/sail npm run dev
```

### Stopping Docker

```bash
./vendor/bin/sail down
```

This preserves your database volume.

## Development environment

Heroes Lodge uses:

| Component | Technology |
|---|---|
| Backend | PHP 8.5 |
| Framework | Laravel 13 |
| Development environment | Laravel Sail |
| Containers | Docker Compose |
| Database | MySQL 8.4 |
| Frontend tooling | Vite 8 |
| Frontend dependencies | npm |

### Useful Sail commands

All commands below are run from the project root.

| Task | Command |
|---|---|
| Start containers | `./vendor/bin/sail up -d` |
| Stop containers | `./vendor/bin/sail down` |
| View container status | `./vendor/bin/sail ps` |
| View application logs | `./vendor/bin/sail logs` |
| Run Artisan | `./vendor/bin/sail artisan` |
| Run migrations | `./vendor/bin/sail artisan migrate` |
| Run tests | `./vendor/bin/sail artisan test` |
| Open a shell in the app container | `./vendor/bin/sail shell` |

You can also run Composer and npm commands through Sail:

```bash
./vendor/bin/sail composer require vendor/package
./vendor/bin/sail npm install package-name
```

## Environment configuration

The `.env` file contains your local environment configuration.

It is created automatically from `.env.example` during setup.

You can modify your local `.env` file when needed, but **never commit it to Git**.

The `.env.example` file contains the default development configuration, including the local database and development admin account settings.

### Development admin accounts

The initial database seeder creates the configured development admin accounts if they do not already exist.

Their details are configured through the following environment variables:

- `DEV_ADMIN_FIRST_NAME`
- `DEV_ADMIN_LAST_NAME`
- `DEV_ADMIN_USERNAME`
- `DEV_ADMIN_EMAIL`
- `DEV_ADMIN_PASSWORD`
- `HEAD_ADMIN_FIRST_NAME`
- `HEAD_ADMIN_LAST_NAME`
- `HEAD_ADMIN_USERNAME`
- `HEAD_ADMIN_EMAIL`
- `HEAD_ADMIN_PASSWORD`

Existing accounts are not overwritten when seeders run again. Changing these values in `.env` will therefore not automatically change an account's existing password or details.

These credentials are intended for local development only.

## Database persistence

The MySQL database is stored in a Docker volume.

Stopping the project with `./stop.sh` or `./vendor/bin/sail down` does not delete the database.

**Warning:** Avoid running the following command unless you intentionally want to delete your local database data:

```bash
./vendor/bin/sail down -v
```

The `-v` option removes Docker volumes, including the database volume.

## Troubleshooting

### Docker is not running

Make sure Docker Desktop or your Docker Engine service is running before executing the setup script.

Windows users should also check that WSL integration is enabled for their Ubuntu distribution.

### Port 80 is already in use

By default, the application is available at `http://localhost`.

If another application is already using port 80, change `APP_PORT` in your `.env` file, for example:

```env
APP_PORT=8080
```

The application will then be available at `http://localhost:8080`.

### Port 5173 is already in use

Change `VITE_PORT` in your `.env` file to another available port.

### Database connection errors

Make sure the MySQL container is running and healthy:

```bash
./vendor/bin/sail ps
```

You can inspect its logs with:

```bash
./vendor/bin/sail logs mysql
```

The automatic setup script waits for MySQL before running migrations.

### Composer or npm dependencies are behaving unexpectedly

Try synchronising the project again:

```bash
./vendor/bin/sail composer sync
```

If you have removed the `vendor` directory, run `./setup.sh` again so the missing dependencies can be installed.

## Contributing

Contributions are welcome!

A typical contribution workflow is:

1. Fork the repository or create a branch from the development branch.
2. Make your changes locally.
3. Test your changes.
4. Commit and push your branch.
5. Open a pull request.

Please avoid committing:

- `.env` files
- `vendor/`
- `node_modules/`
- Local database data
- Other generated local development files

Follow the existing project conventions and keep changes focused on the task you're working on.


Thank you for contributing to Heroes Lodge!
