# AgentPolicy AI — MVP Scope

## Target users
- Independent insurance agents.
- Small insurance agencies and their staff.

## MVP modules
1. Authentication and agency workspace
2. Customer directory and contact details
3. Insurer and insurance product catalogue
4. Policy records and policy documents
5. Premium due dates and renewal tracking
6. Follow-up tasks and activity history
7. Dashboard with active policies, upcoming renewals and overdue follow-ups
8. English and Tamil interface foundations

## Core data model
- users: login identity and account preferences
- agencies: tenant/workspace boundary
- agency_user: user membership and role
- customers: agency-owned customer profiles
- insurers: insurer directory
- products: insurance products offered by insurers
- policies: customer policy, dates, premium, status and references
- premium_payments: premium due/payment history
- follow_ups: tasks, due dates, completion state and owner
- activities: auditable business events

Every agency-owned record must include agency_id. All reads and writes must enforce the authenticated user's agency membership. Never rely on a client-supplied agency_id without authorization checks.

## Architecture
- HTTP controllers: request/response orchestration only.
- Form Requests: validation and authorization.
- Application services/actions: use-case orchestration.
- Models/repositories: persistence and query composition where useful.
- Policies: record-level authorization.
- Events/listeners: side effects such as notifications.
- Jobs: asynchronous reminders and AI tasks.
- Resources: stable API response shapes.

Avoid unnecessary repository interfaces for simple Eloquent CRUD. Introduce abstractions where they protect a domain boundary or enable a real alternative implementation.

## Security and privacy
- Hash passwords using Laravel's supported hashing.
- Validate and authorize every write.
- Keep customer and policy data private to the agency.
- Store secrets only in environment variables or secret storage.
- Validate file type and size for uploaded policy documents; store private files on a non-public disk.
- Keep an audit trail for sensitive changes.
- Do not send personally identifiable customer data to an AI provider unless the user explicitly enables the feature and the data handling is disclosed.

## Performance
- Add indexes for agency_id, customer_id, policy_number, status, renewal_date and due_date as appropriate.
- Paginate customer, policy and activity lists.
- Eager-load related data to avoid N+1 queries.
- Use queued jobs for reminders and external AI calls.
- Cache only data that is safe to share within the correct agency boundary.

## AI roadmap (after core CRM)
- Draft customer follow-up messages from selected policy context.
- Summarize a policy record for an agent.
- Explain policy fields using approved product information.
- Require agent review before sending or saving AI-generated content.
- Do not make coverage guarantees, claim decisions or financial recommendations.

## Delivery sequence
1. Environment and Laravel scaffold
2. Authentication and agency isolation
3. Customer and insurer CRUD
4. Product and policy CRUD
5. Renewals, premium schedules and follow-ups
6. Dashboard and bilingual UI
7. Tests, security review and deployment
8. AI features behind explicit opt-in
