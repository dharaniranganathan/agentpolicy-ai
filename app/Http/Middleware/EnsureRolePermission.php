<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRolePermission
{
    private const ROLES = ['owner', 'admin', 'agent', 'accountant', 'viewer'];
    private const PERMISSIONS = [
        'owner' => ['*'],
        'admin' => ['dashboard.view', 'customers.*', 'policies.*', 'followups.*', 'insurers.*', 'products.*', 'master-data.view', 'master-data.manage', 'commissions.view', 'commissions.manage', 'payments.view', 'payments.manage', 'accounting.view', 'accounting.manage', 'assistant.use', 'notifications.view', 'team.view', 'team.manage'],
        'agent' => ['dashboard.view', 'customers.view', 'customers.manage', 'policies.view', 'policies.manage', 'followups.*', 'insurers.view', 'products.view', 'commissions.view', 'payments.view', 'payments.manage', 'assistant.use', 'notifications.view'],
        'accountant' => ['dashboard.view', 'customers.view', 'policies.view', 'insurers.view', 'products.view', 'commissions.*', 'payments.*', 'accounting.*', 'notifications.view'],
        'viewer' => ['dashboard.view', 'customers.view', 'policies.view', 'followups.view', 'insurers.view', 'products.view', 'master-data.view', 'commissions.view', 'payments.view', 'accounting.view', 'notifications.view'],
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user && ($user->is_active ?? true), 403, 'Your account is inactive.');
        $role = strtolower((string) $user->role);
        abort_unless(in_array($role, self::ROLES, true), 403, 'Your account has no valid role.');
        $permission = $this->permissionForRoute($request->route()?->getName());
        abort_unless($permission !== null && $this->allows($role, $permission), 403, 'You do not have permission to perform this action.');
        return $next($request);
    }

    private function permissionForRoute(?string $name): ?string
    {
        if (! $name) return null;
        if ($name === 'dashboard' || $name === 'locale.update') return 'dashboard.view';
        if (str_starts_with($name, 'team.')) return $name === 'team.index' ? 'team.view' : 'team.manage';
        if (str_starts_with($name, 'master-data.')) return $name === 'master-data.import' ? 'master-data.manage' : 'master-data.view';
        if (str_starts_with($name, 'assistant.')) return 'assistant.use';
        if (str_starts_with($name, 'notifications.')) return 'notifications.view';
        foreach (['customers', 'policies', 'followups', 'insurers', 'products', 'commissions', 'payments', 'accounting'] as $resource) {
            if (! str_starts_with($name, $resource.'.')) continue;
            $action = explode('.', $name, 2)[1];
            if (in_array($action, ['received', 'mark-paid', 'complete'], true)) return $resource.'.manage';
            if (in_array($action, ['index', 'show'], true)) return $resource.'.view';
            if ($name === 'customers.avatar' || $name === 'customers.documents.download') return 'customers.view';
            return $resource.'.manage';
        }
        return null;
    }

    private function allows(string $role, string $permission): bool
    {
        foreach (self::PERMISSIONS[$role] as $allowed) {
            if ($allowed === '*' || $allowed === $permission) return true;
            if (str_ends_with($allowed, '.*') && str_starts_with($permission, substr($allowed, 0, -1))) return true;
        }
        return false;
    }
}
