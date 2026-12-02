# Quick

Personal financial management software by Scacchi Productions.

Built using AI-assisted development with Laravel 12, PHP, SQLite and JavaScript.

## Features

- Bank CSV imports
- Automatic merchant categorization
- Account reconciliation
- Monthly spending analysis
- Available surplus estimation
- Interactive Water Level graphs
- Automatic graph scaling


## Application Screenshots

### Transaction Register

Manage transactions, accounts and spending classifications.

![Transaction Register](docs/screenshots/register.png)

### Water Level

Compare historical balances and estimate available surplus.

![Water Level](docs/screenshots/water-level.png)

### Financial Reports

Explore monthly income, expenses and financial trends.

![Financial Reports](docs/screenshots/reports.png)

### Spending Analysis

Distinguish regular obligations from unusual spending.

![Spending Analysis](docs/screenshots/spending.png)

### Merchant Classification

Customize merchant recognition and transaction rules.

![Merchant Classification](docs/screenshots/merchant-rules.png)

## Testing

44 passing automated tests and 145 assertions.

## Demonstration Edition

All financial records are fictional. This application is independent of the private Quick repository.

## Local Installation

Requires PHP 8.2+, Composer, Node.js, npm and SQLite support.

    composer install
    cp .env.example .env
    touch database/database.sqlite

Configure .env to use SQLite and APP_ENV=local.

    php artisan key:generate
    php artisan migrate
    php artisan db:seed
    php artisan db:seed --class=DemoFinanceSeeder
    npm ci
    npm run build
    php artisan serve --host=127.0.0.1 --port=8091

Sign in with demo@example.com and the password generated
by the demo seeder.

## Running Tests

    php artisan test
