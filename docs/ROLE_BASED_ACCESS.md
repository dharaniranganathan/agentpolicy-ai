# Role-based access control

AgentPolicy AI uses five fixed agency roles with server-side route authorization.

| Role | Summary |
| --- | --- |
| owner | Full agency access, including team management and financial controls |
| admin | Manage agency operations, master data and team members; cannot assign owner/admin |
| agent | Manage customers, policies, follow-ups and premium collections; read commission |
| accountant | Manage commission, premium/payment and accounting records; read policy/customer |
| viewer | Read-only access to permitted agency records |

## Security behavior
- Every authenticated agency route passes through the EnsureRolePermission middleware.
- Inactive accounts are denied even if they still have a valid session.
- Team member queries and updates are scoped to the signed-in agency.
- Admins cannot promote a user to owner/admin; owner assignment is not available through the team form.
- Users cannot change their own role or deactivate themselves through team management.
- Existing agency-level record isolation remains in place.

## Agent-level assignment
The follow-on Agent Assignment feature adds `assigned_agent_id` to customers and policies. Owners/admins assign customers to active agents; policies inherit the customer assignment. Agents can access only their assigned customers and related policies, documents, follow-ups, premium dues/collections, commission entries and policy AI summaries. Existing records remain unassigned after migration and must be assigned by an owner/admin.
