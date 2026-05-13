# Local Development Setup Guide

This repository contains the source code for the application. To run this project locally, you can use either **Docker** (recommended) or **Laravel Herd** (ideal for Windows/macOS users preferring a native, container-free environment).

---

## 🐳 Approach 1: Using Docker (Recommended)

Since this project is already containerized, Docker provides the most consistent environment, mirroring production dependencies.

### Prerequisites
* [Docker Desktop](https://www.docker.com/products/docker-desktop) installed and running. (for windows users)
* Git installed.
* NOTE: If you're using linux, you most likely have docker already installed.

### Step-by-Step Setup

1. **Clone the repository:**
```bash

   git clone <repository-url>
   cd <project-directory>

```

2. Install Composer Dependencies:
If you don't have PHP installed locally on your host machine, use a temporary Docker container to install the vendor dependencies:

```Bash

docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php83-composer:latest \
    composer install --ignore-platform-reqs

```
3. Environment Configuration:
Copy the example environment file to create your local .env:

```Bash

cp .env.example .env

```
Note: Ensure your database host in the .env file is set to the Docker service name (e.g., DB_HOST=mysql or DB_HOST=pgsql).


4. Start the Containers:
Depending on whether the project uses Laravel Sail or a custom docker-compose.yml, run:

Bash

# If using Laravel Sail:
./vendor/bin/sail up -d

# If using custom Docker Compose:
docker-compose up -d


5. Generate App Key and Migrate:
Run these commands inside the application container to finalize the setup:

```Bash

# If using Sail:
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate

# If using custom Docker Compose:
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate

```

6. Access the Application:
Open your browser and navigate to `http://localhost`.



# 🐴 Approach 2: Using Laravel Herd (Windows)
Laravel Herd provides a native, lightning-fast PHP environment for Windows without needing WSL or Docker containers.

Prerequisites
*Laravel Herd* for Windows installed.

Git installed.

### Step-by-Step Setup
1. Clone into a Parked Directory:
By default, Herd serves applications from a specific "parked" directory (usually ~\Herd). Open your terminal (PowerShell or Command Prompt) and run:

```Bash

cd ~\Herd
git clone <repository-url>
cd <project-directory>

```

2. Install Dependencies:
Herd automatically injects PHP and Composer into your terminal's path, so you can run these directly:


```bash

composer install
npm install
npm run build

```

3. Environment Configuration:

```Bash

cp .env.example .env

```

4. Database Configuration (SQLite):
Since the free version of Herd doesn't bundle a background database server like MySQL, the fastest way to get running locally is by using SQLite.

First, update your .env file:

Code snippet
```sh
DB_CONNECTION=sqlite
# Remove or comment out DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

Next, create the database file using PowerShell:

```PowerShell

New-Item -Path database -Name database.sqlite -ItemType File

```

5. Generate App Key and Migrate:

```Bash

php artisan key:generate
php artisan migrate
Access the Application:

```
Herd automatically registers a .test local domain for your project based on the folder name. If your folder is named `my-app`, visit `http://my-app.test` in your browser.