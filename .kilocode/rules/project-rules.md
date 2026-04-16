# Project Rules & Guidelines

## Tech Stack
- **Framework**: Laravel 9.0
- **Language**: PHP 8.0
- **Frontend**: 
  - Blade Templates
  - Livewire 2.10
  - Bootstrap 4 (via AdminLTE 3)
  - jQuery 3.2
- **Admin Theme**: AdminLTE 3
- **Build Tool**: Laravel Mix (Webpack)

## Coding Standards
- **PHP**: Follow PSR-12 coding standards.
- **Naming**: 
  - Controllers: `SingularController` (e.g., `UserController`)
  - Models: `Singular` (e.g., `User`)
  - Tables: `plural_snake_case` (e.g., `users`)
  - Views: `kebab-case` (e.g., `users/index.blade.php`)

## Preferred Libraries & Patterns
- **Tables**: Use `rappasoft/laravel-livewire-tables` for dynamic data tables.
- **Forms**: Use Livewire for stateful forms where applicable.
- **Auditing**: Models are audited using `owen-it/laravel-auditing`.
- **Excel**: Use `maatwebsite/excel` for imports/exports.

## Frontend Guidelines
- Use Bootstrap 4 utility classes for styling.
- Avoid custom CSS unless absolutely necessary; put custom styles in `resources/sass/app.scss`.
- Use AdminLTE components (Cards, Infoboxes, Modals) for UI consistency.

## Database
- Use Migrations for all schema changes.
- Use Seeders for static data (like StatusTypes, UserLevels).
- UUIDs are not strictly enforced unless seen in existing migrations (default to auto-increment ID).

## Security & Restrictions
- **Restricted Files**: The `.env` file is strictly restricted and should not be edited or read unless explicitly instructed by the user for environment setup.

## Documentation
- **Module Documentation**: When creating a new module, always create a corresponding documentation file in `docs/modules/` written in plain, straight English. Explain what the module does, its key components, and how it relates to other parts of the system.