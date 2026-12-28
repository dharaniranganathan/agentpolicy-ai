<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
class EnsureCustomerPortal {
 public function handle(Request $request, Closure $next): Response {
  $account=DB::table('customer_portal_accounts')->where('id',$request->session()->get('customer_portal_account_id'))->where('is_active',true)->first();
  if (! $account) return redirect()->guest(route('portal.login'));
  $customer=DB::table('customers')->where('id',$account->customer_id)->first();
  abort_unless($customer,401);
  $request->attributes->set('portalAccount',$account);
  $request->attributes->set('portalCustomer',$customer);
  return $next($request);
 }
}