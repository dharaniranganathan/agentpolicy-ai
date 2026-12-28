<?php

namespace App\\Services;

use App\\Models\\CollectionTransaction;
use App\\Models\\FinancialAuditEvent;
use App\\Models\\PremiumPayment;
use App\\Models\\User;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Str;
use Illuminate\\Validation\\ValidationException;

class RecordPremiumCollection
{
    public function handle(User $actor, int $paymentId, array $data): CollectionTransaction
    {
        return DB::transaction(function () use ($actor, $paymentId, $data) {
            $due = PremiumPayment::query()
                ->where('agency_id', $actor->agency_id)
                ->whereKey($paymentId)
                ->lockForUpdate()
                ->firstOrFail();

            $amount = round((float) $data['amount'], 2);
            $outstanding = round((float) $due->amount_due - (float) $due->paid_amount, 2);

            if ($amount <= 0 || $amount > $outstanding) {
                throw ValidationException::withMessages([
                    'amount_received' => 'The collection must be greater than zero and cannot exceed the outstanding balance.',
                ]);
            }

            $receipt = 'AP-' . $actor->agency_id . '-' . now()->format('ymd') . '-' . Str::upper(Str::random(8));

            $transaction = CollectionTransaction::create([
                'agency_id' => $actor->agency_id,
                'premium_payment_id' => $due->id,
                'recorded_by' => $actor->id,
                'receipt_number' => $receipt,
                'amount' => $amount,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'received_at' => $data['received_at'] ?? now(),
                'external_reference' => $data['external_reference'] ?? null,
                'status' => 'posted',
            ]);

            $newPaid = round((float) $due->paid_amount + $amount, 2);
            $due->update([
                'paid_amount' => $newPaid,
                'paid_at' => $data['received_at'] ?? now(),
                'status' => $newPaid >= (float) $due->amount_due ? 'paid' : 'partial',
            ]);

            FinancialAuditEvent::create([
                'agency_id' => $actor->agency_id,
                'actor_user_id' => $actor->id,
                'event_type' => 'premium_collection_recorded',
                'subject_type' => CollectionTransaction::class,
                'subject_id' => $transaction->id,
                'metadata' => [
                    'premium_payment_id' => $due->id,
                    'amount' => number_format($amount, 2, '.', ''),
                    'receipt_number' => $receipt,
                ],
            ]);

            return $transaction;
        }, 3);
    }
}
