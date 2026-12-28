# AgentPolicy AI — Complete Business Suite

## Modules in this branch
- **Claims management:** agency- and agent-scoped claim register, policy/customer ownership validation, claim amount/type, insurer reference and status lifecycle. Claim evidence can be uploaded through the existing encrypted customer-document workflow under the Claim category.
- **Sales pipeline:** lead capture, source/product interest, expected premium, agent assignment, stages and next follow-up. Conversion creates a customer record; policy creation remains a separate, deliberate step after proposal acceptance.
- **WhatsApp and SMS:** outbound message audit history with per-send consent confirmation. WhatsApp uses Meta Cloud API; SMS uses Twilio. No messages are sent unless the matching provider is configured.
- **Commission payouts:** separate partial agent payout ledger with transaction locking and a guard against paying more than the expected commission amount. This does not alter insurer receipt reconciliation.
- **Customer self-service portal:** separate login/session, customer-only policy view, encrypted document download and service-request submission. Staff provision portal credentials using the customer portal account form on the customer profile.
- **Business intelligence:** agency KPIs, six-month posted collection trend, three-month historical average and renewal/claim/lead/follow-up priorities. The historical average is descriptive, not a guaranteed forecast.

## Setup
After pulling the branch, run:

```bash
php artisan migrate
php artisan test
```

## Messaging provider configuration
Set secrets in the deployment environment only; never commit API keys.

```dotenv
AGENTPOLICY_WHATSAPP_TOKEN=
AGENTPOLICY_WHATSAPP_PHONE_NUMBER_ID=
AGENTPOLICY_WHATSAPP_API_VERSION=v23.0
AGENTPOLICY_TWILIO_SID=
AGENTPOLICY_TWILIO_TOKEN=
AGENTPOLICY_TWILIO_FROM=
```

Use a WhatsApp-enabled Meta Cloud API phone number and a Twilio-enabled SMS sender. Follow the provider's opt-in, approved-template, opt-out and local messaging rules. The CRM asks the sender to confirm customer consent for each send; this confirmation is an operational safeguard, not proof of legal consent.

## Customer portal provisioning
On a customer's CRM profile, an authorized staff member creates or updates a portal account with an email and a temporary password of at least 12 characters. Share it through a secure out-of-band channel, not through the CRM notes or URL. The customer can change the password from the portal after signing in. A password-reset email flow and forced first-login password rotation remain recommended before public launch.

## Security and production checklist
- All staff CRM queries are agency scoped; agent lists are further scoped to assigned records.
- Customer portal sessions are separate from staff authentication and can access only the signed-in customer's policies, documents and requests.
- Customer files remain encrypted using the existing Laravel APP_KEY. Back up APP_KEY securely; losing it can make existing encrypted documents unreadable.
- Configure HTTPS, rate limits, backups, monitoring, retention and deletion workflows, privacy notices, and incident response before storing real customer information.
- Test provider webhooks and delivery states in a staging environment. The initial messaging flow records synchronous provider acceptance; it does not guarantee handset delivery.
- Review all role permissions and run the full CI suite before merging.
