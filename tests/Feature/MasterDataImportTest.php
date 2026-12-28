<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Insurer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MasterDataImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_insurer_csv_import_adds_and_updates_only_the_current_agency(): void
    {
        $agency = Agency::create(['name' => 'Agency One']);
        $other = Agency::create(['name' => 'Agency Two']);
        $user = User::create(['agency_id' => $agency->id, 'name' => 'Agent', 'email' => 'agent@example.test', 'password' => 'password-password', 'role' => 'owner']);
        Insurer::create(['agency_id' => $agency->id, 'name' => 'Existing Insurer', 'phone' => '111']);
        Insurer::create(['agency_id' => $other->id, 'name' => 'Existing Insurer', 'phone' => '222']);
        $csv = "name,phone,email,website\nExisting Insurer,999,info@example.test,https://example.test\nNew Insurer,888,,\n";

        $this->actingAs($user)->post(route('master-data.import'), [
            'data_type' => 'insurers',
            'source_name' => 'Test catalogue',
            'file' => UploadedFile::fake()->createWithContent('insurers.csv', $csv),
        ])->assertRedirect(route('master-data.index'));

        $this->assertDatabaseHas('insurers', ['agency_id' => $agency->id, 'name' => 'Existing Insurer', 'phone' => '999']);
        $this->assertDatabaseHas('insurers', ['agency_id' => $agency->id, 'name' => 'New Insurer']);
        $this->assertDatabaseHas('insurers', ['agency_id' => $other->id, 'name' => 'Existing Insurer', 'phone' => '222']);
    }

    public function test_product_import_requires_insurer_in_same_agency_and_records_skipped_rows(): void
    {
        $agency = Agency::create(['name' => 'Agency One']);
        $user = User::create(['agency_id' => $agency->id, 'name' => 'Agent', 'email' => 'agent@example.test', 'password' => 'password-password', 'role' => 'owner']);
        $insurer = Insurer::create(['agency_id' => $agency->id, 'name' => 'Local Insurer']);
        $csv = "insurer_name,name,category,description\nLocal Insurer,Health Secure,Health,Health cover\nUnknown Insurer,Other Plan,Life,\n";

        $this->actingAs($user)->post(route('master-data.import'), [
            'data_type' => 'products',
            'source_name' => 'Insurer catalogue',
            'file' => UploadedFile::fake()->createWithContent('products.csv', $csv),
        ])->assertRedirect(route('master-data.index'));

        $this->assertDatabaseHas('products', ['agency_id' => $agency->id, 'insurer_id' => $insurer->id, 'name' => 'Health Secure']);
        $this->assertDatabaseHas('master_data_sync_runs', ['agency_id' => $agency->id, 'rows_seen' => 2, 'rows_created' => 1, 'rows_skipped' => 1]);
    }
}
