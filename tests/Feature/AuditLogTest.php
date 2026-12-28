<?php

namespace Tests\Feature;

use App\Models\District;
use Database\Seeders\DatabaseSeeder;

class AuditLogTest extends RegionTestCase
{
    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $operator = $this->userWithRole('operator');
        $log = $this->captureLog('audit');

        $response = $this->actingAs($operator, 'api')
            ->patchJson("/api/cities/{$this->city->id}", ['name' => 'Kota Mataram'])
            ->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertSame($this->city->id, $lines[0]['context']['id']);
        $this->assertSame(['name' => ['old' => 'Mataram', 'new' => 'Kota Mataram']], $lines[0]['context']['changes']);
        $this->assertSame($response->headers->get('X-Request-Id'), $lines[0]['extra']['request_id']);
    }

    public function test_created_dan_deleted_mencatat_semua_kolom(): void
    {
        $this->actingAs($this->userWithRole('admin'), 'api');
        $log = $this->captureLog('audit');

        $id = $this->postJson('/api/districts', ['city_id' => $this->city->id, 'code' => '52.71.05', 'name' => 'Selaparang'])
            ->json('data.id');
        $this->deleteJson("/api/districts/{$id}")->assertNoContent();

        [$created, $deleted] = $this->logLines($log);
        $this->assertSame('district.created', $created['message']);
        $this->assertSame(['city_id', 'code', 'name'], array_keys($created['context']['changes']));
        $this->assertSame(['old' => null, 'new' => $this->city->id], $created['context']['changes']['city_id']);
        $this->assertSame('district.deleted', $deleted['message']);
        $this->assertSame(['old' => 'Selaparang', 'new' => null], $deleted['context']['changes']['name']);
    }

    public function test_restore_hanya_menulis_satu_baris(): void
    {
        $this->district->delete();
        $this->actingAs($this->userWithRole('admin'), 'api');
        $log = $this->captureLog('audit');

        $this->postJson("/api/districts/{$this->district->id}/restore")->assertOk();

        $this->assertSame(['district.restored'], array_column($this->logLines($log), 'message'));
    }

    public function test_request_yang_ditolak_tidak_menulis_audit_log(): void
    {
        $log = $this->captureLog('audit');

        $this->actingAs($this->userWithRole('user'), 'api')
            ->deleteJson("/api/cities/{$this->city->id}")->assertForbidden();

        $this->actingAs($this->userWithRole('admin'), 'api');
        $this->deleteJson("/api/cities/{$this->city->id}")->assertStatus(409);
        $this->postJson('/api/cities', [])->assertUnprocessable();

        $this->assertSame([], $this->logLines($log));
    }

    public function test_perubahan_tanpa_login_mencatat_user_id_null(): void
    {
        $log = $this->captureLog('audit');

        $this->province->update(['name' => 'NTB Baru']);

        $lines = $this->logLines($log);
        $this->assertSame('province.updated', $lines[0]['message']);
        $this->assertNull($lines[0]['context']['user_id']);
    }

    public function test_seeder_tidak_menulis_audit_log(): void
    {
        // Kosongkan data awal agar tidak bentrok dengan kode dari seeder
        District::query()->forceDelete();
        $this->city->forceDelete();
        $this->province->forceDelete();
        $log = $this->captureLog('audit');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame([], $this->logLines($log));
    }
}
