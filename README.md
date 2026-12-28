# AgentPolicy AI

A responsive insurance-agent CRM starter for independent agents and small agencies, built on Laravel.

## Included MVP modules
- Agency registration, sign-in and sign-out.
- Agency-scoped customer records.
- Insurer and insurance-product catalogue.
- Policy records and renewal dates.
- Premium due schedule with separate multi-instalment collection transactions and receipt history.
- Commission rules by product, insurer or agency default, expected commission calculation and partial receipt reconciliation.
- Agency income and expense cashbook with audit events and monthly totals.
- Follow-up task creation and completion.
- Dashboard for active policies, upcoming renewals and overdue follow-ups.
- English/Tamil language preference with translated primary navigation.
- Optional, consent-based AI policy summary. The AI integration is disabled until configured and deliberately excludes customer identity, policy number and free-text notes from its prompt.

## Complete business suite

The current feature branch adds:
- Claims register and claim-status workflow.
- Sales pipeline and lead-to-customer conversion.
- Consent-confirmed WhatsApp Cloud API and Twilio SMS dispatch with message history.
- Agent commission payout ledger and payout limits based on insurer commission actually received.
- Separate customer portal for policy/document access and service requests.
- Agency business intelligence with aggregate KPIs, collection trends and opt-in AI summaries.
- Staff service-request queue for customer portal submissions.

See [docs/COMPLETE_BUSINESS_SUITE.md](docs/COMPLETE_BUSINESS_SUITE.md) for setup, provider configuration and security notes.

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

## Optional AI configuration (Groq free tier)

The AI assistant is configured to use Groq's OpenAI-compatible API by default. Groq offers a free, rate-limited API tier; quotas and model availability can change. The default model is `openai/gpt-oss-20b`.

1. Create an account at [Groq Console](https://console.groq.com/) and generate an API key.
2. Add the following values to your private local `.env` file or deployment environment. Never commit the key or paste it into chat.

   ```dotenv
   AGENTPOLICY_AI_ENABLED=true
   AGENTPOLICY_AI_API_KEY=your-groq-api-key
   AGENTPOLICY_AI_BASE_URL=https://api.groq.com/openai/v1
   AGENTPOLICY_AI_MODEL=openai/gpt-oss-20b
   ```

3. Run `php artisan config:clear` and restart the app.

The application remains disabled until both the enable flag and API key are configured. Every assistant request requires an explicit consent checkbox. The agent's typed question and agency-level aggregate figures are sent to Groq; customer names, contact details, policy numbers, uploaded documents and CRM free-text notes are not automatically included. Never type personal customer data into the AI question. Free-tier rate limits apply. The assistant is not a coverage determination, legal/tax opinion or financial recommendation.

## Architecture and security
- Laravel controllers validate input; agency ownership is checked on record access.
- Agency-owned tables carry `agency_id`; queries and foreign-key validation are scoped to the signed-in agency.
- Passwords are hashed; web forms use CSRF protection.
- Lists are paginated and common lookup paths are indexed.
- AI is disabled by default and requires per-request consent.
- Do not upload identity documents or real customer records to a development Codespace. Use synthetic test data until production security, backups, privacy notices, retention, access controls and deployment are reviewed.

## Product demo

See [`docs/DEMO_VIDEO_SCRIPT.md`](docs/DEMO_VIDEO_SCRIPT.md) for the 4–5 minute screen-recording storyboard and privacy checklist. It is a recording plan, not a captured video. Record the actual running application after the Codespaces end-to-end check using synthetic data only.

## Current status and limitations
This is an MVP foundation, not yet production-ready. The financial sprint now includes a multi-instalment premium collection ledger, commission rules and reconciliation, and an agency income/expense cashbook. It still needs a full end-to-end browser run in Codespaces, complete Tamil translation of every screen, automated scheduled reminders and customer/agent notifications, secure policy-document upload, role/permission management, deeper accounting controls and reports, subscription billing, deployment hardening, production backup/monitoring, and a formal privacy/security review. No insurer APIs, payment gateway, email or WhatsApp delivery provider is integrated yet. Do not use real customer data until production controls are reviewed. No insurer APIs or premium payment gateway are integrated.


## Load fictional demo data

After the application is installed and migrations have run, create a ready-to-explore demo workspace:

```bash
php artisan db:seed
```

Demo sign-in:
- Email: `demo@agentpolicy.test`
- Password: `AgentPolicy@123`

The seeder creates a fictional agency, six customers, three insurers, three products, six policies, premium dues and sample receipts, commission rules and entries, follow-ups, and cashbook transactions. Renewal dates include 30-day, 7-day and 1-day examples so the reminder workflow can be explored. All names, contact details, policy numbers, receipts and transactions are synthetic test data.

### Demo accounts

All accounts use the same sample password: `AgentPolicy@123`.

| Role | Email |
| --- | --- |
| Existing demo agent | `demo@agentpolicy.test` |
| Owner | `demo-owner@agentpolicy.test` |
| Admin | `demo-admin@agentpolicy.test` |
| Accountant | `demo-accountant@agentpolicy.test` |
| Viewer | `demo-viewer@agentpolicy.test` |

Use these accounts only in a local development/demo environment. Do not use these credentials in production or expose a public demo with these passwords.

The seeder is designed to be repeatable and updates its own demo records rather than creating a fresh duplicate set on every run. Never enter real customer data into a public demo environment.
