# Delicosa Food Industries

Bilingual WordPress site with a GSAP home page, product catalogue and enquiry forms.
The deployable theme is in theme/. The root is a Docker Compose project.

## Coolify

Use Compose with /docker-compose.yaml on main, base directory /.
Attach https://delicosa.com.eg to wordpress on internal port 80 only.
Keep database internal. Set DELICOSA_ADMIN_EMAIL in the runtime environment.
Coolify supplies SERVICE_PASSWORD_64_DB, SERVICE_PASSWORD_64_ROOT and
SERVICE_PASSWORD_64_ADMIN. Keep their generated values stable and private.

On first boot the application installs WordPress before Apache starts.
Sign in at /wp-admin/ as delicosa_manager with the generated ADMIN value.
Change the password inside WordPress. Subsequent deployments do not reset it.
Configure SMTP and verify delivery before relying on email notifications.
Requests also appear in WordPress. Configure contact details in Delicosa settings.

Back up both volumes (dbdata and wpfiles) before infrastructure changes.
The bundled theme is refreshed from Git on startup. Edit theme code here.
Manage product content and uploaded images from WordPress.
The health check requires real Delicosa markup on the home page.
Never serve theme/index.php directly or expose this repository as a PHP root.
