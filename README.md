# Innopark IT — Admin Panel
Laravel 13 + Tailwind CSS 4 + Vite + Spatie Permission (RBAC), SQLite.
## Run
```bash
cd ~/workspace/innoparkit-admin
php artisan serve --host=127.0.0.1 --port=8000
# open http://127.0.0.1:8000
```
Frontend rebuild: `npm install && npm run build` (dev: `npm run dev`).
## Demo login (local only — change before any deployment)
- Super Admin: `admin@innoparkit.com` / `password` (set via SUPER_ADMIN_* in .env)
- Admin: `joy@innoparkit.com` / `password` · Editor/Viewer demo users also `password`
## Modules
Auth (login/logout/forgot/reset/remember), dashboard with DB stats + registration chart,
users (search/filter/CRUD/bulk/activate), roles & permissions (module-grouped RBAC),
protected Super Admin (backend-enforced), settings with logo/favicon upload,
dark/light mode persisted per user, activity logs, responsive collapsible sidebar.
## Tests
`php artisan test` — feature tests for auth, CRUD, permission enforcement, Super Admin protection, logo upload.
