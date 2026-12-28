<?php

namespace App\\Http\\Controllers;

use App\\Models\\CashbookEntry;
use App\\Models\\CollectionTransaction;
use App\\Models\\CommissionEntry;
use App\\Models\\FollowUp;
use App\\Models\\Policy;
use Illuminate\\Http\\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $today = now()->startOfDay();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $cashbook = CashbookEntry::where('agency_id', $agencyId);
        $collections = CollectionTransaction::where('agency_id', $agencyId)->where('status', 'posted');
        $commissions = CommissionEntry::where('agency_id', $agencyId);

        $monthlyCollections = collect();
        for ($offset = 5; $offset >= 0; $offset--) {
            $month = now()->startOfMonth()->subMonths($offset);
            $monthlyCollections->push([
                'label' => $month->format('M'),
                'amount' => (float) (clone $collections)
                    ->whereBetween('received_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                    ->sum('amount'),
            ]);
        }

        $maxCollection = max(1, (float) $monthlyCollections->max('amount'));

        return view('dashboard', [
            'activePolicies' => Policy::where('agency_id', $agencyId)->where('status', 'active')->count(),
            'totalCustomers' => \\App\\Models\\Customer::where('agency_id', $agencyId)->count(),
            'renewalsCount' => Policy::where('agency_id', $agencyId)->whereBetween('renewal_date', [$today, $today->copy()->addDays(30)])->count(),
            'renewals' => Policy::with(['customer', 'insurer'])->where('agency_id', $agencyId)->whereBetween('renewal_date', [$today, $today->copy()->addDays(30)])->orderBy('renewal_date')->limit(6)->get(),
            'overdueFollowUps' => FollowUp::where('agency_id', $agencyId)->whereNull('completed_at')->where('due_at', '<', now())->count(),
            'upcomingFollowUps' => FollowUp::with('customer')->where('agency_id', $agencyId)->whereNull('completed_at')->orderBy('due_at')->limit(6)->get(),
            'monthCollections' => (clone $collections)->whereBetween('received_at', [$monthStart, $monthEnd])->sum('amount'),
            'pendingCommission' => (clone $commissions)->sum('expected_amount') - (clone $commissions)->sum('received_amount'),
            'monthIncome' => (clone $cashbook)->where('entry_type', 'income')->whereBetween('entry_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->sum('amount'),
            'monthExpenses' => (clone $cashbook)->where('entry_type', 'expense')->whereBetween('entry_date', [$monthStart->toDateString(), $monthEnd->toDateString()])->sum('amount'),
            'monthlyCollections' => $monthlyCollections,
            'maxCollection' => $maxCollection,
            'recentCollections' => CollectionTransaction::with('premiumPayment.policy.customer')
                ->where('agency_id', $agencyId)->where('status', 'posted')
                ->latest('received_at')->limit(5)->get(),
        ]);
    }
}
