# AgentPolicy AI — Product Strategy & Roadmap

**Status:** Product direction approved  
**Target:** Individual insurance agents and small agencies  
**Positioning:** Mobile-first insurance CRM + accounting + commission management  
**Business model:** Free Basic + paid Premium  
**Stack:** Laravel 12, PHP 8.2+, MySQL in production, SQLite for local development, Blade responsive UI  
**Languages:** English and Tamil

## 1. Product vision

AgentPolicy AI helps an agent or small agency manage the complete operating cycle:

1. Acquire and maintain customer relationships.
2. Track policies, premiums, renewals and follow-ups.
3. Record collections without confusing customer premium money with agency income.
4. Calculate commission expected, earned, received and outstanding.
5. Record business expenses and produce trustworthy financial reports.
6. Notify customers and agents with consent-aware reminders.
7. Use AI to reduce administration while keeping the agent in control.

**Product promise:** Every customer, every policy, every rupee collected, every rupee earned and every rupee pending — in one place.

## 2. Target users and jobs to be done

### Individual agent
- Add customers and policies quickly from a phone.
- Never miss a renewal or follow-up.
- Know how much premium is due and what has actually been collected.
- Know expected versus received commission.
- Track travel, phone, marketing and other business expenses.
- Share a clean customer/policy statement.

### Small agency owner
- Manage multiple agents under one agency.
- Assign customers and policies to agents.
- See agent-wise production, collections and commission.
- Approve expenses and commission payouts.
- Reconcile insurer statements against expected commission.
- Control roles, access and agency subscription.

## 3. Differentiation

The main differentiator is **complete accounting and commission management connected to CRM records**.

Do not compete on a long checklist of generic CRM features. Make these workflows excellent:

1. Policy-to-commission lifecycle: policy issued → commission expected → commission accrued → insurer statement matched → commission received → agent payout (if applicable).
2. Premium collection register: due → part collected → fully collected → receipt issued → remittance/reconciliation tracked.
3. Agency cashbook: income, expenses, transfers, owner contributions/drawings and balances.
4. Reconciliation: expected commission versus insurer-reported and bank-received amount.
5. Agent performance: policies, premium volume, commission and follow-up conversion.

**Accounting integrity rule:** Customer premium collected on behalf of an insurer is not automatically agency revenue. Keep customer premium collections and insurer remittances separate from commission income and business expenses. Reports must label gross premium volume separately from agency income.

## 4. Feature priorities

### P0 — Foundation and trust
- Agency-scoped data access on every query, relationship, export and background job.
- Roles: owner/admin, agent, accounts staff (permission-based).
- Customer, insurer, product, policy and follow-up CRUD.
- Policy renewal and premium due dates.
- Append-only collection transactions (multiple instalments per due item).
- Audit trail for financial create/update/void actions; never silently overwrite or delete a posted transaction.
- English/Tamil UI for all new screens.
- Database backups, restore test, privacy notice, retention policy and secure production configuration.

### P1 — Core financial differentiator (first paid-value release)
- Commission plans/rules by insurer, product, policy type and effective date.
- Commission calculation preview with manual override reason and approval.
- Commission ledger: expected, accrued, received, reversed and paid out.
- Insurer commission statements/import (CSV first), matching and discrepancy queue.
- Income/expense cashbook with categories, payment method, date and attachments.
- Agent-wise commission allocation and payout register.
- Financial dashboard: premium collected, premium outstanding, commission expected/received/outstanding, expenses and net operating result.
- CSV export and printable statements.

### P2 — Retention and workflow automation
- In-app notifications for agents.
- Customer email reminders; WhatsApp/SMS only after provider approval, consent capture and cost controls.
- Renewal reminder schedule (e.g. 30/15/7/1 days, configurable).
- Delivery status, retry handling, quiet hours, opt-out and message templates in English/Tamil.
- Daily agent digest and overdue follow-up queue.
- Customer payment receipts and policy summary sharing with access expiry.

### P3 — AI and agency growth
- AI policy PDF/image extraction with human verification before saving.
- AI-generated customer messages, never auto-send without agent approval.
- Voice-assisted data entry in English/Tamil.
- Commission anomaly and renewal opportunity insights with explainable source data.
- Customer self-service portal and claim tracking.
- Multi-branch/advanced agency analytics.

## 5. Free Basic and Premium packaging

Pricing is a hypothesis to validate with 10–20 agents, not a final market price.

| Capability | Free Basic | Premium |
|---|---|---|
| Customers and policies | Limited starter allowance | Higher/unlimited fair-use allowance |
| Follow-ups and renewal calendar | Basic | Automation and team assignment |
| Premium due/collection register | Basic manual records | Instalments, receipts and reconciliation |
| Commission | Manual summary | Rules, ledger, statement matching |
| Income and expenses | Basic monthly totals | Full cashbook, categories and reports |
| Agency/team users | One user | Multiple users and role permissions |
| Notifications | In-app | Email and optional paid WhatsApp/SMS |
| Exports | Basic | CSV/PDF and advanced reports |
| AI assistance | Small trial allowance | Metered usage with limits |

Suggested initial validation bands:
- Free: ₹0.
- Premium Individual: test ₹149–₹249/month.
- Premium Agency: test ₹499–₹999/month, depending on seats and usage.
- Annual plans only after retention and willingness-to-pay are validated.

Do not promise unlimited WhatsApp/SMS or AI usage in a low-cost plan. Pass through or cap variable provider costs. Offer a clear upgrade path and never lock a customer's ability to export their own data.

## 6. Recommended Laravel architecture

Keep the current Laravel 12 application as a modular monolith. Avoid microservices at this stage.

### Suggested module boundaries
- Identity & Tenancy: Agency, User, membership, roles, permissions.
- CRM: Customer, contact preferences, activities, follow-ups.
- Policy: Insurer, Product, Policy, policy documents.
- Collections: PremiumDue, CollectionTransaction, Receipt, Remittance.
- Commission: CommissionRule, CommissionAccrual, CommissionReceipt, AgentCommissionPayout, ReconciliationBatch, ReconciliationLine.
- Accounting: FinancialAccount, JournalEntry, JournalLine, ExpenseCategory.
- Notifications: NotificationPreference, NotificationLog, templates, queued delivery.
- Subscription: Plan, Subscription, UsageCounter, feature entitlements.
- Reporting: query services/read models for dashboards and exports.
- AI: provider abstraction, consent checks, redaction and usage metering.

### Accounting design
Use an auditable journal rather than treating one mutable payment row as the full ledger.

Core tables (all agency-owned records include agency_id):
- financial_accounts: cash/bank, premium-in-transit liability, commission income, expenses, agent payable, insurer payable and owner equity accounts.
- journal_entries: date, reference, description, source type/id, status (draft/posted/reversed), created_by, posted_at.
- journal_lines: journal_entry_id, financial_account_id, debit, credit, optional customer_id/policy_id/agent_user_id; enforce positive one-sided line amounts and balanced entries in a domain service/database transaction.
- collection_transactions: premium_due_id, amount, received_at, method, external_reference, receipt_number, recorded_by, status.
- commission_rules: insurer/product scope, calculation basis, rate/fixed amount, effective_from/to, approval state.
- commission_accruals: policy_id, agent_user_id, rule snapshot, gross premium basis, expected amount, accrued amount, status.
- commission_receipts: insurer statement reference, amount received, received_at, bank reference.
- reconciliation_batches and reconciliation_lines: imported source rows, matched record, variance and resolution.
- business_expenses: category, vendor, amount, date, payment method, attachment metadata, approval status.
- agent_commission_payouts: agent, amount, period, paid_at, payment reference.

Post financial events through services such as PostCollection, AccrueCommission, RecordCommissionReceipt, RecordExpense, PayAgentCommission and ReverseJournalEntry. Each service must run in a DB transaction, validate agency ownership, create journal lines, and write an audit event. Posted entries are immutable; corrections use reversals and replacement entries.

### Laravel implementation conventions
- Controllers: HTTP validation and response only.
- Form Requests: validation and authorization.
- Policies: record-level authorization.
- Actions/Services: business workflows and transactions.
- Repositories only where query complexity or testability justifies them; do not add abstraction for every Eloquent model.
- Events/listeners: notifications and non-critical side effects after commit.
- Queues: email/SMS/WhatsApp delivery and report generation.
- Scheduler: renewal and follow-up scans; make jobs idempotent.
- Database: foreign keys, unique constraints, decimal monetary columns, indexes on agency_id + due_date/status and pagination.
- Tests: unit tests for calculations; feature tests for agency isolation, permissions, idempotency, reversals and balanced journals.

## 7. Implementation roadmap

### Sprint 0 — Stabilise existing MVP
- Run the application end-to-end in Codespaces.
- Confirm all migrations and CI tests pass.
- Add missing feature tests for every agency-scoped module.
- Add role/permission baseline and audit-event conventions.
- Replace mutable cumulative premium payment handling with separate collection transaction records.
- Add backup/restore and deployment checklist.

### Sprint 1 — Collection transactions
- Add premium_due_items and collection_transactions.
- Support multiple partial collections against one due item.
- Calculate outstanding amount from posted transactions.
- Add receipt number and printable receipt.
- Prevent over-collection unless explicitly configured.
- Add correction via void/reversal, not destructive delete.
- Add tests for partial, full, duplicate and cross-agency transactions.

### Sprint 2 — Commission engine
- Add commission rule CRUD with effective dates and approval.
- Snapshot the applied rule on each accrual.
- Calculate expected commission from eligible policy/premium events.
- Support manual adjustment with reason and approval.
- Add commission ledger and agent-wise views.
- Test rounding, rule changes, cancellations and reversals.

### Sprint 3 — Cashbook and accounting
- Add chart of accounts, journal entries and journal lines.
- Add expense entry and approval.
- Post collections, commission accrual/receipt, expenses and agent payouts through domain actions.
- Enforce balanced journals and immutable posted entries.
- Add monthly income/expense and cash/bank reports.
- Verify that premium volume is not reported as agency revenue.

### Sprint 4 — Reconciliation and agency controls
- Import insurer commission statement CSV.
- Match by policy/reference/amount/date with manual exception resolution.
- Add agent assignment, role permissions and approval limits.
- Add agent performance and agency financial dashboards.
- Add export and audit history.

### Sprint 5 — Notifications and paid plans
- Add in-app agent notification centre.
- Add customer notification preferences and consent records.
- Add email delivery, templates, retry and delivery logs.
- Add WhatsApp/SMS provider adapter behind feature flags and usage limits.
- Add Free/Premium feature entitlements, usage metering and subscription management.

### Sprint 6 — AI and customer portal
- Add policy document extraction with human verification.
- Add AI message drafting and daily business insights.
- Add customer portal with secure, expiring access.
- Add claim status tracking and customer-facing policy/receipt history.

## 8. Security, privacy and compliance guardrails

- Enforce agency_id scoping in policies, queries, jobs, exports and file downloads; never trust a submitted agency ID.
- Use role-based permissions and least privilege.
- Encrypt sensitive files at rest where supported; use private storage and signed, expiring URLs.
- Keep secrets out of Git; use environment/secret management.
- Record consent and opt-out for customer communications; comply with applicable Indian telecom/DLT and WhatsApp business requirements before sending messages.
- Do not send personal customer data or policy documents to AI providers without explicit informed consent, data minimisation and provider review.
- Financial data changes must be auditable. Do not hard-delete posted financial events.
- Define retention, export, correction and deletion workflows with appropriate legal review.
- Treat the product as business recordkeeping software, not an insurer, broker, tax adviser or payment institution. Validate insurance distribution, accounting and tax workflows with qualified professionals before production.

## 9. Product success metrics

Measure:
- Weekly active agents and agency retention.
- Policies and customers actively managed.
- Renewal reminders sent and renewal follow-up completion.
- Premium collection records reconciled.
- Commission expected versus received and reconciliation variance.
- Time taken to close monthly accounts.
- Free-to-paid conversion and paid churn.
- Notification delivery, opt-out and complaint rates.
- Financial posting errors and unresolved audit exceptions (target zero).

## 10. First release acceptance criteria

The first paid-value release is ready only when:
1. An agent can create a premium due item and record multiple partial collections.
2. Outstanding balance is calculated from transaction history, not overwritten manually.
3. Commission rules can calculate expected commission and preserve the applied rule snapshot.
4. An agency can record commission received and reconcile variances.
5. An agency can record expenses and view income/expense reports.
6. Customer premium collections are separated from agency commission income.
7. Every financial transaction has an audit trail and correction mechanism.
8. Cross-agency access tests pass for every new endpoint and export.
9. English and Tamil are available on all new workflows.
10. CI passes and a backup/restore test is documented.

## 11. Immediate next development task

Start with Sprint 0 and Sprint 1. Do not begin WhatsApp automation or advanced AI before financial records are trustworthy. The first code change should introduce append-only collection transactions and migrate the existing premium payment screen to calculate paid/outstanding totals from the transaction history.
