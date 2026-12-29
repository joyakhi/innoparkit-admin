#!/usr/bin/env bash
# Build a flattened deployment zip for shared hosting (cPanel) where the app
# root is web-accessible (e.g. cbmacademybd.com/admin): public/ contents are
# flattened beside index.php. Permissions are baked into the zip so no manual
# chmod is needed after extraction.
set -euo pipefail
cd "$(dirname "$0")"
APP_URL="${APP_URL:-https://cbmacademybd.com/admin}"
OUT="${OUT:-innoparkit-admin-deploy.zip}"
STAGE="$(mktemp -d)/admin"
mkdir -p "$STAGE"

echo "==> Building frontend assets"
npm run build

echo "==> Assembling flattened app in $STAGE"
cp -r app bootstrap config database resources routes vendor artisan composer.json composer.lock "$STAGE/"
cp -r public/. "$STAGE/"
# public/storage is a symlink to storage/app/public locally; flattened it
# would collide with the app storage/ dir. Uploads are served by the
# /storage/{path} Laravel route instead, so drop the copied link/dir.
rm -rf "$STAGE/storage"
mkdir -p "$STAGE/storage/app/public/ads" "$STAGE/storage/framework/cache/data" \
         "$STAGE/storage/framework/sessions" "$STAGE/storage/framework/views" \
         "$STAGE/storage/logs" "$STAGE/bootstrap/cache"
# Point index.php at flattened paths
sed -i "s|__DIR__.'/../vendor/autoload.php'|__DIR__.'/vendor/autoload.php'|; \
        s|__DIR__.'/../bootstrap/app.php'|__DIR__.'/bootstrap/app.php'|; \
        s|__DIR__.'/../storage/framework/maintenance.php'|__DIR__.'/storage/framework/maintenance.php'|" \
        "$STAGE/index.php"
# Protect app files now that app root is web-accessible
cat >> "$STAGE/.htaccess" <<'HT'

<FilesMatch "^\.env|composer\.(json|lock)|artisan$">
    Require all denied
</FilesMatch>
RewriteRule ^(app|bootstrap|config|database|resources|routes|vendor)/ - [F,L]
# storage/{path} must reach Laravel (public-storage route serves uploads);
# only the private/framework/log internals stay blocked.
RewriteRule ^storage/(framework|logs|app)/ - [F,L]
HT
# Production env ships as .env.seed only: extract-overwrite must not replace
# the live .env (fresh APP_KEY each deploy broke encrypted API keys).
# AppServiceProvider copies seed -> .env only when .env is missing.
cp .env.example "$STAGE/.env.seed"
APP_KEY="${APP_KEY:-base64:$(head -c 32 /dev/urandom | base64)}"
python3 - "$STAGE/.env.seed" "$APP_URL" "$APP_KEY" <<'PY'
import re,sys
path,url,key=sys.argv[1],sys.argv[2],sys.argv[3]
s=open(path).read()
for k,v in {'APP_NAME':'"InnoPark IT"','APP_ENV':'production','APP_KEY':key,'APP_DEBUG':'false',
            'APP_URL':url,'DB_CONNECTION':'sqlite','SESSION_DRIVER':'file','CACHE_STORE':'file',
            'QUEUE_CONNECTION':'sync','MAIL_MAILER':'log',
            'APP_DEPLOY_VERSION':__import__('time').strftime('%Y%m%d%H%M%S'),
            'SESSION_PATH':(__import__('urllib.parse',fromlist=['urlparse']).urlparse(url).path.rstrip('/') or '/'),
            'SESSION_SECURE_COOKIE':'true' if url.startswith('https') else 'false'}.items():
    s=re.sub(rf'^{k}=.*$',f'{k}={v}',s,flags=re.M) if re.search(rf'^{k}=',s,re.M) else s+f'\n{k}={v}\n'
open(path,'w').write(s)
PY
# Ship the seeded DB only as a first-install seed. It must NOT be named
# database.sqlite in the zip: extract-overwrite would replace the live DB
# and wipe real pageviews, settings and saved API keys on every deploy.
# AppServiceProvider copies the seed into place only when no live DB exists.
[ -f database/database.sqlite ] && cp database/database.sqlite "$STAGE/database/database.seed.sqlite"
rm -f "$STAGE/database/database.sqlite"
# Guarantee no stray test text ships in custom-code / ad-code fields
# (a stray 'joy' once rendered above the header from custom_code_header)
python3 - "$STAGE/database/database.seed.sqlite" <<'PY'
import sqlite3,sys,os
p=sys.argv[1]
if os.path.exists(p):
    c=sqlite3.connect(p)
    c.execute("update settings set value='' where key in ('custom_code_before_head','custom_code_header','custom_code_footer','adsense_activation_code','seo_ga_code','gemini_api_key')")
    c.execute("update ad_spaces set desktop_code=null, mobile_code=null")
    c.commit(); c.close()
PY

echo "==> Setting permissions (folders 755, files 644, storage/cache 775, sqlite 664)"
find "$STAGE" -type d -exec chmod 755 {} +
find "$STAGE" -type f -exec chmod 644 {} +
chmod -R 775 "$STAGE/storage" "$STAGE/bootstrap/cache"
[ -f "$STAGE/database/database.seed.sqlite" ] && chmod 664 "$STAGE/database/database.seed.sqlite"

echo "==> Zipping to $OUT"
rm -f "$OUT"
(cd "$(dirname "$STAGE")" && zip -qr "$OLDPWD/$OUT" admin -x 'admin/storage/logs/*')
ls -lh "$OUT"
echo "Done. Upload $OUT to the domain folder in cPanel File Manager and extract."
