# AgentPolicy AI — Privacy and Data Governance

This document defines operational requirements for handling customer, policy and financial data. It is not legal advice or a substitute for a jurisdiction-specific privacy assessment.

## Data minimisation

- Collect only fields needed to service a customer, policy, claim, payment or follow-up.
- Avoid storing identity-document numbers in free-text notes.
- Do not put secrets, payment card details or authentication credentials in notes or attachments.
- Restrict AI context to the minimum information required for the requested feature. Aggregate-only business summaries should remain the default.

## Consent and transparency

- Publish a clear privacy notice describing purposes, categories of data, retention, service providers, contact details and customer rights.
- Record the source, timestamp, purpose and version of customer consent where consent is the chosen legal basis.
- Keep marketing consent separate from service/transactional communications.
- Respect opt-outs and maintain suppression records so opted-out contacts are not re-added accidentally.
- Obtain appropriate consent before transmitting documents or personal information to an AI or messaging provider.

## Access control

- Use agency and assigned-agent scope for staff access.
- Use customer-specific scope for portal access.
- Review privileged accounts periodically and remove access promptly when staff leave.
- Never share customer portal passwords through notes, URLs or unencrypted email.
- Require strong unique passwords; enable multi-factor authentication at the hosting/identity layer until application-level MFA is implemented and tested.

## Retention and deletion

Define a retention schedule by data category (leads, customer profiles, policies, claims, communications, documents, financial records and audit events) with a documented business/legal basis. Do not delete statutory financial or insurance records solely because a customer requests account closure.

When a verified deletion or correction request is received:
1. Verify the requester's identity and authority.
2. Identify all records and processors involved.
3. Check contractual, insurance, accounting and legal retention obligations.
4. Restrict or correct data where appropriate; delete or anonymise only when permitted.
5. Record the decision, actions, exceptions and completion date.
6. Propagate deletion to processors where required and confirm backup expiry handling.

Backups should expire according to the documented schedule; deleted records may remain in protected backups until those backups expire. Restores must reapply deletion/suppression records where required.

## Data subject request workflow

Until a dedicated in-product workflow is implemented, designate a privacy contact and maintain a controlled request register with: request ID, received date, identity verification, request type, systems searched, legal hold/retention review, decision, action owner, completion date and response evidence. Do not place copies of identity documents in ordinary CRM notes.

## AI and third-party processors

- Maintain a register of processors, data categories, purpose, region, retention and contract/terms review.
- Do not send customer documents to AI unless the user explicitly confirms the action and the provider is approved for that data.
- Explain that AI-extracted policy fields are suggestions and require human verification.
- Do not use AI output as an automated coverage, claim eligibility, tax or legal decision.

## Review cadence

Review this policy at least annually and after material changes to providers, data flows, product features or applicable law. Obtain qualified legal/privacy advice for India DPDP Act obligations and any other applicable requirements.
