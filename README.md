# Expense Management System

A web-based application developed using Laravel and Vue.js to record, manage, search and monitor personal expenses.

## Main Features
- Expense dashboard with total expenditure and category summaries.
- Create, view, edit and delete expenses.
- Search expenses using keywords.
- Filter expenses by category.
- REST API for expense operations.
- Form validation and error handling.
- Automated frontend and backend tests.

## Technologies
- PHP 8.5
- Laravel 13
- Vue.js and JavaScript
- HTML5 and CSS
- SQLite
- Vite
- Pest and PHPUnit
- Vitest

## Expense Categories
- Travel
- Food
- Other

## Installation
1. Clone the repository.
2. Run `composer install`.
3. Run `npm install`.
4. Copy `.env.example` to `.env`.
5. Run `php artisan key:generate`.
6. Configure the SQLite database and run `php artisan migrate`.
7. Run `npm run build`.
8. Start the application using `php artisan serve`.

## Testing
- Laravel tests: 9 passed.
- Laravel assertions: 28.
- Vitest frontend tests: 5 passed.
- Vite production build: successful.

## REST API
| Method | Endpoint | Purpose |
|---|---|---|
| GET | /api/expenses | List expenses |
| GET | /api/expenses/{id} | View one expense |
| POST | /api/expenses | Create expense |
| PUT | /api/expenses/{id} | Update expense |
| DELETE | /api/expenses/{id} | Delete expense |

## Academic Information
- Module: U19971 – Programming Frameworks & Languages
- Assessment: Assessment 1 – Digital Artifact
- Project: Expense Management System
- Programme: BEng (Hons) Software Engineering
- Institution: Saegis Campus
