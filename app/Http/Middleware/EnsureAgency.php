<?php

namespace App\\Http\\Middleware;

use Closure;
use Illuminate\\Http\\Request;
use Symfony\\Component\\HttpFoundation\\Response;

class EnsureAgency
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user() && $request->user()->agency_id, 403, 'Agency workspace required.');\n        app()->setLocale($request->user()->locale === 'ta' ? 'ta' : 'en');
        return $next($request);
    }
}