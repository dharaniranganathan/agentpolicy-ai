# AgentPolicy AI

A responsive insurance-agent CRM starter for independent agents and small agencies, built on Laravel.

## Included MVP modules
- Agency registration, sign-in and sign-out.
- Agency-scoped customer records.
- Insurer and insurance-product catalogue.
- Policy records and renewal dates.
- Premium due schedule and payment receipt tracking.
- Follow-up task creation and completion.
- Dashboard for active policies, upcoming renewals and overdue follow-ups.
- English/Tamil language preference with translated primary navigation.
- Optional, consent-based AI policy summary. The AI integration is disabled until configured and deliberately excludes customer identity, policy number and free-text notes from its prompt.

## Run in GitHub Codespaces (Android-friendly)
1. Open this repository and choose **Code → Codespaces → Create codespace on main**.
2. Wait for the devcontainer to build. It runs `.devcontainer/setup.sh`, which scaffolds Laravel, installs Composer dependencies, configures SQLite and runs migrations.
3. If the Codespace was created before the latest commits, open its terminal and run:

   ```bash
   bash .devcontainer/setup.sh
   ```

4. Start the app:

   ```bash
   php artisan serve --host=0.0.0.0
   ```

5. Open the forwarded port 8000 and create your agency account.

## Optional AI configuration
AI is off by default. To enable the opt-in policy summary, configure these environment variables in the Codespace (never commit real secrets):

- `AGENTPOLICY_AI_ENABLED=true`
- `AGENTPOLICY_AI_API_KEY=your-provider-key`
- `AGENTPOLICY_AI_BASE_URL=https://api.openai.com/v1`
- `AGENTPOLICY_AI_MODEL=gpt-4o-mini`

Each summary requires the agent to tick an explicit consent checkbox. Only limited policy fields are sent; the feature is an explanatory aid, not a coverage determination or financial recommendation.

## Architecture and security
- Laravel controllers validate input; agency ownership is checked on record access.
- Agency-owned tables carry `agency_id`; queries and foreign-key validation are scoped to the signed-in agency.
- Passwords are hashed; web forms use CSRF protection.
- Lists are paginated and common lookup paths are indexed.
- AI is disabled by default and requires per-request consent.
- Do not upload identity documents or real customer records to a development Codespace. Use synthetic test data until production security, backups, privacy notices, retention, access controls and deployment are reviewed.

## Current status and limitations
This is an MVP foundation, not yet production-ready. It still needs full end-to-end execution in Codespaces, automated test verification, complete Tamil translation of every screen, automated scheduled reminders/email/SMS, secure policy-document upload, role/permission management, audit event coverage, deployment hardening and a formal privacy/security review. No insurer APIs or premium payment gateway are integrated.
