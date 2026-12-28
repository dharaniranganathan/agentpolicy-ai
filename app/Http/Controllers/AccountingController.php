<?php

namespace App\Http\Controllers;

use App\Models\CashbookEntry;
use App\Models\FinancialAuditEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $agencyId = $request->user()->agency_id;
        $query = CashbookEntry::where('agency_id', $agencyId);
        return view('accounting.index', [
            'entries' => $query->latest('entry_date')->latest('id')->paginate(25),
            'income' => (clone $query)->where('entry_type', 'income')->sum('amount'),
            'expenses' => (clone $query)->where('entry_type', 'expense')->sum('amount'),
            'monthIncome' => (clone $query)->where('entry_type', 'income')->whereBetween('entry_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount'),
            'monthExpenses' => (clone $query)->where('entry_type', 'expense')->whereBetween('entry_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'entry_type' => ['required', Rule::in(['income', 'expense'])],
            'category' => 'required|string|max:80',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01|max:9999999999',
            'entry_date' => 'required|date',
            'payment_method' => ['required', Rule::in(['cash', 'upi', 'bank_transfer', 'card', 'cheque', 'other'])],
            'reference' => 'nullable|string|max:120',
        ]);

        DB::transaction(function () use ($request, $data) {
            $entry = CashbookEntry::create($data + [
                'agency_id' => $request->user()->agency_id,
                'recorded_by' => $request->user()->id,
            ]);
            FinancialAuditEvent::create([
                'agency_id' => $request->user()->agency_id,
                'actor_user_id' => $request->user()->id,
                'event_type' => 'cashbook_entry_recorded',
                'subject_type' => CashbookEntry::class,
                'subject_id' => $entry->id,
                'metadata' => ['entry_type' => $entry->entry_type, 'amount' => $entry->amount, 'category' => $entry->category],
            ]);
        }, 3);

        return back()->with('success', 'Accounting entry recorded.');
    }
}
