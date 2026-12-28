<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\CashbookEntry;
use App\Models\CollectionTransaction;
use App\Models\CommissionEntry;
use App\Models\CommissionRule;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\Insurer;
use App\Models\Policy;
use App\Models\PremiumPayment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Seed a synthetic agency workspace that is safe to run more than once.
     * All records are deliberately fictional and isolated to this demo agency.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $agency = Agency::firstOrCreate(
                ['name' => 'AgentPolicy Demo Agency'],
                ['default_locale' => 'en']
            );

            $agent = User::updateOrCreate(
                ['email' => 'demo@agentpolicy.test'],
                [
                    'name' => 'Demo Agent',
                    'agency_id' => $agency->id,
                    'role' => 'agent',
                    'locale' => 'en',
                    'password' => Hash::make('AgentPolicy@123'),
                ]
            );

            // Additional demo logins make each RBAC role easy to preview.
            $roleUsers = [
                ['name' => 'Demo Owner', 'email' => 'demo-owner@agentpolicy.test', 'role' => 'owner'],
                ['name' => 'Demo Admin', 'email' => 'demo-admin@agentpolicy.test', 'role' => 'admin'],
                ['name' => 'Demo Accountant', 'email' => 'demo-accountant@agentpolicy.test', 'role' => 'accountant'],
                ['name' => 'Demo Viewer', 'email' => 'demo-viewer@agentpolicy.test', 'role' => 'viewer'],
            ];

            foreach ($roleUsers as $roleUser) {
                User::updateOrCreate(
                    ['email' => $roleUser['email']],
                    [
                        'name' => $roleUser['name'],
                        'agency_id' => $agency->id,
                        'role' => $roleUser['role'],
                        'locale' => 'en',
                        'password' => Hash::make('AgentPolicy@123'),
                        'is_active' => true,
                    ]
                );
            }

            $insurerSpecs = [
                ['name' => 'Sundaram Secure Insurance', 'phone' => '1800-000-1001', 'email' => 'support@sundaram-demo.test', 'website' => 'https://example.com'],
                ['name' => 'National Shield Life', 'phone' => '1800-000-1002', 'email' => 'support@nationalshield-demo.test', 'website' => 'https://example.com'],
                ['name' => 'BrightCare Health', 'phone' => '1800-000-1003', 'email' => 'support@brightcare-demo.test', 'website' => 'https://example.com'],
            ];

            $insurers = [];
            foreach ($insurerSpecs as $spec) {
                $insurers[$spec['name']] = Insurer::updateOrCreate(
                    ['agency_id' => $agency->id, 'name' => $spec['name']],
                    array_merge($spec, ['agency_id' => $agency->id, 'assigned_agent_id' => $agent->id])
                );
            }

            $productSpecs = [
                ['insurer' => 'Sundaram Secure Insurance', 'name' => 'Family Motor Protect', 'category' => 'Motor', 'description' => 'Comprehensive motor cover - fictional demo product.'],
                ['insurer' => 'National Shield Life', 'name' => 'Future Family Life', 'category' => 'Life', 'description' => 'Term life cover - fictional demo product.'],
                ['insurer' => 'BrightCare Health', 'name' => 'Family Health Plus', 'category' => 'Health', 'description' => 'Family floater health cover - fictional demo product.'],
            ];

            $products = [];
            foreach ($productSpecs as $spec) {
                $insurer = $insurers[$spec['insurer']];
                $products[$spec['name']] = Product::updateOrCreate(
                    ['agency_id' => $agency->id, 'insurer_id' => $insurer->id, 'name' => $spec['name']],
                    ['category' => $spec['category'], 'description' => $spec['description']]
                );
            }

            $customerSpecs = [
                ['name' => 'Arun Kumar', 'phone' => '9000000101', 'email' => 'arun.demo@example.test', 'address' => 'Vellore, Tamil Nadu'],
                ['name' => 'Meena Raj', 'phone' => '9000000102', 'email' => 'meena.demo@example.test', 'address' => 'Katpadi, Tamil Nadu'],
                ['name' => 'Karthik S', 'phone' => '9000000103', 'email' => 'karthik.demo@example.test', 'address' => 'Gudiyatham, Tamil Nadu'],
                ['name' => 'Priya Anand', 'phone' => '9000000104', 'email' => 'priya.demo@example.test', 'address' => 'Ranipet, Tamil Nadu'],
                ['name' => 'Ravi Chandran', 'phone' => '9000000105', 'email' => 'ravi.demo@example.test', 'address' => 'Chennai, Tamil Nadu'],
                ['name' => 'Divya M', 'phone' => '9000000106', 'email' => 'divya.demo@example.test', 'address' => 'Arcot, Tamil Nadu'],
            ];

            $customers = [];
            foreach ($customerSpecs as $spec) {
                $customers[$spec['name']] = Customer::updateOrCreate(
                    ['agency_id' => $agency->id, 'email' => $spec['email']],
                    array_merge($spec, ['agency_id' => $agency->id])
                );
            }

            $policySpecs = [
                ['number' => 'DEMO-MTR-1001', 'customer' => 'Arun Kumar', 'insurer' => 'Sundaram Secure Insurance', 'product' => 'Family Motor Protect', 'premium' => 12500, 'renewal_days' => 30, 'status' => 'active'],
                ['number' => 'DEMO-LIF-1002', 'customer' => 'Meena Raj', 'insurer' => 'National Shield Life', 'product' => 'Future Family Life', 'premium' => 24000, 'renewal_days' => 7, 'status' => 'active'],
                ['number' => 'DEMO-HLT-1003', 'customer' => 'Karthik S', 'insurer' => 'BrightCare Health', 'product' => 'Family Health Plus', 'premium' => 18500, 'renewal_days' => 1, 'status' => 'active'],
                ['number' => 'DEMO-MTR-1004', 'customer' => 'Priya Anand', 'insurer' => 'Sundaram Secure Insurance', 'product' => 'Family Motor Protect', 'premium' => 9800, 'renewal_days' => 75, 'status' => 'active'],
                ['number' => 'DEMO-LIF-1005', 'customer' => 'Ravi Chandran', 'insurer' => 'National Shield Life', 'product' => 'Future Family Life', 'premium' => 30000, 'renewal_days' => 180, 'status' => 'active'],
                ['number' => 'DEMO-HLT-1006', 'customer' => 'Divya M', 'insurer' => 'BrightCare Health', 'product' => 'Family Health Plus', 'premium' => 15000, 'renewal_days' => -15, 'status' => 'expired'],
            ];

            $policies = [];
            foreach ($policySpecs as $spec) {
                $startDate = now()->subYear()->toDateString();
                $renewalDate = now()->addDays($spec['renewal_days'])->toDateString();
                $policy = Policy::updateOrCreate(
                    ['agency_id' => $agency->id, 'policy_number' => $spec['number']],
                    [
                        'customer_id' => $customers[$spec['customer']]->id,\n                        'assigned_agent_id' => $agent->id,
                        'insurer_id' => $insurers[$spec['insurer']]->id,
                        'product_id' => $products[$spec['product']]->id,
                        'premium_amount' => $spec['premium'],
                        'frequency' => 'annual',
                        'start_date' => $startDate,
                        'renewal_date' => $renewalDate,
                        'status' => $spec['status'],
                        'notes' => 'Synthetic sample record. Do not treat as a real insurance policy.',
                    ]
                );
                $policies[$spec['number']] = $policy;

                $dueDate = now()->addDays($spec['renewal_days'] - 5)->toDateString();
                $payment = PremiumPayment::updateOrCreate(
                    ['agency_id' => $agency->id, 'policy_id' => $policy->id, 'due_date' => $dueDate],
                    [
                        'amount_due' => $spec['premium'],
                        'paid_amount' => 0,
                        'paid_at' => null,
                        'status' => 'due',
                        'reference' => 'DEMO-DUE-' . $spec['number'],
                        'notes' => 'Demo premium schedule item.',
                    ]
                );

                if (in_array($spec['number'], ['DEMO-MTR-1001', 'DEMO-LIF-1002'], true)) {
                    $receivedAmount = $spec['number'] === 'DEMO-MTR-1001' ? 5000 : 12000;
                    $receipt = 'DEMO-RCPT-' . substr($spec['number'], -4);
                    CollectionTransaction::updateOrCreate(
                        ['agency_id' => $agency->id, 'receipt_number' => $receipt],
                        [
                            'premium_payment_id' => $payment->id,
                            'recorded_by' => $agent->id,
                            'amount' => $receivedAmount,
                            'payment_method' => 'upi',
                            'received_at' => now()->subDays(3),
                            'external_reference' => 'DEMO-UPI-' . substr($spec['number'], -4),
                            'status' => 'posted',
                        ]
                    );
                    $payment->update([
                        'paid_amount' => $receivedAmount,
                        'paid_at' => now()->subDays(3),
                        'status' => 'partial',
                    ]);
                }
            }

            $rule = CommissionRule::updateOrCreate(
                ['agency_id' => $agency->id, 'name' => 'Demo standard commission'],
                ['insurer_id' => null, 'product_id' => null, 'rate_percent' => 10, 'is_active' => true]
            );

            foreach ($policies as $policy) {
                CommissionEntry::updateOrCreate(
                    ['policy_id' => $policy->id],
                    [
                        'agency_id' => $agency->id,
                        'commission_rule_id' => $rule->id,
                        'premium_basis' => $policy->premium_amount,
                        'rate_percent' => 10,
                        'expected_amount' => round((float) $policy->premium_amount * 0.10, 2),
                        'received_amount' => $policy->policy_number === 'DEMO-MTR-1001' ? 500 : 0,
                        'status' => $policy->policy_number === 'DEMO-MTR-1001' ? 'partial' : 'pending',
                        'received_at' => $policy->policy_number === 'DEMO-MTR-1001' ? now()->subDays(2)->toDateString() : null,
                        'reference' => $policy->policy_number === 'DEMO-MTR-1001' ? 'DEMO-COMM-1001' : null,
                    ]
                );
            }

            $followUps = [
                ['title' => 'Call Meena about life policy renewal', 'customer' => 'Meena Raj', 'days' => 1],
                ['title' => 'Share health policy renewal options', 'customer' => 'Karthik S', 'days' => 0],
                ['title' => 'Check motor policy documents', 'customer' => 'Arun Kumar', 'days' => -1],
                ['title' => 'Quarterly customer relationship call', 'customer' => 'Priya Anand', 'days' => 4],
            ];
            foreach ($followUps as $item) {
                FollowUp::updateOrCreate(
                    ['agency_id' => $agency->id, 'title' => $item['title']],
                    [
                        'customer_id' => $customers[$item['customer']]->id,
                        'policy_id' => null,
                        'description' => 'Sample follow-up created by the demo data seeder.',
                        'due_at' => now()->addDays($item['days'])->setTime(10, 0),
                        'completed_at' => null,
                    ]
                );
            }

            $cashbookEntries = [
                ['reference' => 'DEMO-CASH-001', 'type' => 'income', 'category' => 'Commission', 'description' => 'Sample commission received', 'amount' => 2500, 'days' => -4],
                ['reference' => 'DEMO-CASH-002', 'type' => 'income', 'category' => 'Service fee', 'description' => 'Sample policy service income', 'amount' => 500, 'days' => -2],
                ['reference' => 'DEMO-CASH-003', 'type' => 'expense', 'category' => 'Travel', 'description' => 'Sample customer visit travel expense', 'amount' => 350, 'days' => -1],
                ['reference' => 'DEMO-CASH-004', 'type' => 'expense', 'category' => 'Office', 'description' => 'Sample stationery expense', 'amount' => 450, 'days' => -6],
            ];
            foreach ($cashbookEntries as $entry) {
                CashbookEntry::updateOrCreate(
                    ['agency_id' => $agency->id, 'reference' => $entry['reference']],
                    [
                        'recorded_by' => $agent->id,
                        'entry_type' => $entry['type'],
                        'category' => $entry['category'],
                        'description' => $entry['description'],
                        'amount' => $entry['amount'],
                        'entry_date' => now()->addDays($entry['days'])->toDateString(),
                        'payment_method' => 'upi',
                    ]
                );
            }
        });
    }
}
