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

## Merged site (2026-12-29)
Public frontend: `/` tech-solution homepage (hero, services, AI services, instant quote
calculator, portfolio with category filter, about, testimonials, FAQ, newsletter,
latest blog posts, WhatsApp button), `/services`, `/about`, `/contact` (messages in DB),
`/blog` magazine listing with search/category/tag pages and `/blog/{slug}` articles
(pageviews counter, related posts, share links).
Admin: Posts (mirrors Innopark add-post: title/summary/visual+source content editor,
category+subcategory, tags, featured image+description, keywords, post owner, status),
Categories, Ad Spaces (11 spaces exactly like Innopark admin, desktop/mobile banners,
Create Ad Code image+URL, AdSense activation code in footer), Portfolio, Testimonials,
Newsletter subscribers, Messages, Settings tabs (General incl. maintenance mode,
Logo, Contact, Social Media, Custom Codes before-</head>/header/footer, Email SMTP,
Font). Language/Social Login/Route settings intentionally later.
Deploy: `bash deploy.sh` builds assets, assembles flattened cPanel layout, bakes in
755/644 (storage 775, sqlite 664) permissions and zips. Vite manifest resolves in both
normal `public/build` and flattened `build/` layouts (AppServiceProvider public-path rebind).
