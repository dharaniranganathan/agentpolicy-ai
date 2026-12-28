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

## Important scope limitation
This version does not yet implement per-agent record ownership/assignment. An agent can access records permitted to the agent role within their agency. Add created_by / assigned_to relationships and record policies before promising agent-only customer/policy visibility.
