# backend

Laravel-style API scaffolding generated from the provided ERD:

- Roles
- Schools
- Departments
- Professions
- Users
- News types
- News

## Added

- Migrations for all entities and relationships.
- Eloquent models with relationships.
- API controllers for CRUD operations.
- Form requests for validation.
- Routes in `routes/api.php`.
- Seeders for initial roles (`Admin`, `Teacher`).
- React integration examples in `docs/react-integration.md`.

## Next steps

1. Install Laravel framework (if this repository is not yet a full Laravel app).
2. Run migrations and seeders:
   - `php artisan migrate`
   - `php artisan db:seed`
3. Connect React frontend to API endpoints under `/api`.
