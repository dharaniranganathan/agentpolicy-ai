<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\FollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VoiceCaptureController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->where('agency_id', $request->user()->agency_id)
            ->when($request->user()->role === 'agent', fn ($query) => $query->where('assigned_agent_id', $request->user()->id))
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);

        return view('voice-notes.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $customerRule = Rule::exists('customers', 'id')->where('agency_id', $user->agency_id);
        if ($user->role === 'agent') {
            $customerRule->where('assigned_agent_id', $user->id);
        }

        $data = $request->validate([
            'customer_id' => ['required', 'integer', $customerRule],
            'transcript' => ['required', 'string', 'min:3', 'max:5000'],
            'summary' => ['nullable', 'string', 'max:500'],
            'follow_up_title' => ['nullable', 'string', 'max:180', 'required_with:follow_up_due_at'],
            'follow_up_due_at' => ['nullable', 'date', 'after_or_equal:today', 'required_with:follow_up_title'],
        ]);

        $customer = Customer::query()
            ->where('agency_id', $user->agency_id)
            ->when($user->role === 'agent', fn ($query) => $query->where('assigned_agent_id', $user->id))
            ->findOrFail($data['customer_id']);

        DB::transaction(function () use ($data, $user, $customer) {
            Activity::create([
                'agency_id' => $user->agency_id,
                'user_id' => $user->id,
                'event' => 'voice_note_logged',
                'subject_type' => Customer::class,
                'subject_id' => $customer->id,
                'description' => trim(($data['summary'] ?? 'Voice note') . "\n\nTranscript: " . $data['transcript']),
                'created_at' => now(),
            ]);

            if (! empty($data['follow_up_due_at'])) {
                FollowUp::create([
                    'agency_id' => $user->agency_id,
                    'customer_id' => $customer->id,
                    'title' => $data['follow_up_title'],
                    'description' => 'Created from a confirmed voice note.',
                    'due_at' => $data['follow_up_due_at'],
                ]);
            }
        });

        return redirect()->route('voice-notes.index')->with('success', 'Voice note saved to the customer timeline' . (! empty($data['follow_up_due_at']) ? ' and follow-up created.' : '.'));
    }
}
