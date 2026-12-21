#!/bin/bash
set -euo pipefail
cd /var/www/html
test -s wp-config.php
: "${WORDPRESS_DB_PASSWORD:?Missing database password}"
mkdir -p wp-content/themes/delicosa
cp -a /opt/delicosa/. wp-content/themes/delicosa/
wpcli() { wp --allow-root --url=https://delicosa.com.eg "$@"; }
if ! wpcli core is-installed; then
  test "${#DELICOSA_ADMIN_PASSWORD}" -ge 24
  wpcli core install --title=Delicosa --admin_user=delicosa_manager --admin_email="$DELICOSA_ADMIN_EMAIL" --admin_password="$DELICOSA_ADMIN_PASSWORD" --skip-email
fi
unset DELICOSA_ADMIN_PASSWORD
wpcli core update-db
if ! wpcli theme is-active delicosa; then
  wpcli theme activate delicosa
fi
wpcli eval-file /opt/setup.php
exec apache2-foreground
