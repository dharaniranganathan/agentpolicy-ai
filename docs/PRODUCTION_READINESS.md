# AgentPolicy AI — Production Readiness Runbook

This runbook is a release gate, not a claim that the application is already production-certified. Complete and record every item in the target hosting environment before onboarding real customers.

## 1. Environment and deployment

- Use a supported PHP 8.2+ runtime and the production database engine selected for the deployment.
- Set `APP_ENV=production`, `APP_DEBUG=false`, a strong unique `APP_KEY`, and HTTPS-only application URLs.
- Keep `.env`, provider tokens, database credentials and backup credentials outside Git and outside public web roots.
- Configure the web server document root to Laravel's `public/` directory only.
- Run `composer install --no-dev --prefer-dist --optimize-autoloader`, `php artisan migrate --force`, `php artisan config:cache`, `php artisan route:cache` (only if all routes support caching), and `php artisan view:cache`.
- Ensure `storage/` and `bootstrap/cache/` are writable by the application user, not world-writable.
- Configure a real queue worker and scheduler if queued notifications or scheduled reminders are enabled.
- Keep customer documents on private storage. Never expose `storage/app/private` through a public symlink.

## 2. Secrets and encryption key

- Generate a unique production `APP_KEY`; do not reuse a development or test key.
- Store an encrypted, access-controlled copy of `APP_KEY` in a separate secrets vault.
- Never rotate `APP_KEY` casually: encrypted customer files and other Laravel-encrypted values may become unreadable.
- If rotation is required, plan and test a controlled decrypt/re-encrypt migration with a verified backup first.
- Store WhatsApp, Twilio, AI, database, SMTP and cloud-storage credentials in the hosting secret manager or environment configuration.
- Rotate provider credentials immediately if they are exposed.

## 3. Backup policy and restore drill

Recommended starting policy (adjust to business/legal requirements):
- Database: automated encrypted daily backups; retain 30 daily and 12 monthly copies.
- Private documents: encrypted daily incremental backup or storage-provider versioning; retain at least 30 days.
- Configuration: separately back up deployment configuration and the encryption key in a secrets vault.
- Keep at least one backup copy in a separate account or region from production.
- Restrict backup read/restore permissions to named administrators; log access.
- Alert on failed, late or unusually small backups.

### Restore procedure

1. Declare a maintenance window and stop writes/queue workers.
2. Provision a clean, patched environment and restore the matching application release.
3. Restore the database and private document storage from the same recovery point.
4. Restore the matching `APP_KEY` securely before attempting to read encrypted documents.
5. Run migrations only after confirming the restored release and database schema are compatible.
6. Verify staff login, agency isolation, agent assignment, customer portal isolation, policy reads, document decryption, financial ledgers and scheduled tasks.
7. Re-enable traffic and workers; record recovery time and any data-loss window.

Perform a restore drill at least quarterly. A successful backup job alone does not prove that data can be restored.

## 4. Security release gate

- HTTPS, secure cookies, CSRF protection and appropriate session lifetime are enabled.
- Production debug output is disabled; errors are logged without exposing customer data or secrets.
- Rate-limit login, password reset, AI and messaging endpoints.
- Enforce least-privilege staff roles and agency/agent/customer ownership checks on every read and write.
- Review customer portal access separately from staff access.
- Verify private document authorization and encryption with negative cross-customer and cross-agency tests.
- Enable dependency alerts and run the repository security audit workflow.
- Complete an independent penetration test before broad public launch.

## 5. Monitoring and incident response

- Monitor application errors, queue failures, scheduled task health, disk capacity, database health and backup freshness.
- Do not log passwords, access tokens, full policy documents, customer identity numbers or payment credentials.
- Define named incident owners and a process to disable compromised accounts and rotate secrets.
- Preserve relevant audit logs, investigate scope, contain access, restore safely and document corrective actions.
- Establish customer/regulator notification procedures with qualified legal/privacy advice for the applicable jurisdiction.

## 6. External provider readiness

- Test WhatsApp/SMS in provider sandbox or controlled test recipients before production.
- Confirm opt-in, approved templates, opt-out handling, sender identity and applicable messaging rules.
- Test email delivery, bounce handling and password reset before enabling customer portal onboarding.
- Confirm AI provider data-processing terms and obtain appropriate consent before sending any personal or policy data.

## 7. Go-live sign-off

Record owner, date and evidence for: restore drill, security review, privacy notice, retention schedule, provider consent checks, test suite, monitoring alerts and rollback plan. Do not treat a green CI run as a substitute for environment-specific validation.
