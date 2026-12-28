<?php

namespace App\Http\Controllers;

use App\Models\CashbookEntry;
use App\Models\CollectionTransaction;
use App\Models\FollowUp;
use App\Models\Policy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $today = now()->startOfDay();

        return view('dashboard', [
            'activePolicies' => Policy::where('agency_id', $agencyId)->where('status', 'active')->count(),
            'renewalsCount' => Policy::where('agency_id', $agencyId)->whereBetween('renewal_date', [$today, $today->copy()->addDays(30)])->count(),
            'renewals' => Policy::with(['customer', 'insurer'])->where('agency_id', $agencyId)->whereBetween('renewal_date', [$today, $today->copy()->addDays(30)])->orderBy('renewal_date')->limit(8)->get(),
            'overdueFollowUps' => FollowUp::where('agency_id', $agencyId)->whereNull('completed_at')->where('due_at', '<', now())->count(),
            'upcomingFollowUps' => FollowUp::with('customer')->where('agency_id', $agencyId)->whereNull('completed_at')->orderBy('due_at')->limit(8)->get(),
            'monthlyCollections' => CollectionTransaction::where('agency_id', $agencyId)->where('status', 'posted')->whereBetween('received_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount'),
        ]);
    }
}
