<?php

namespace Tests\Feature;

class RestoreTest extends RegionTestCase
{
    public function test_admin_bisa_memulihkan_district(): void
    {
        $this->district->delete();

        $this->actingAs($this->userWithRole('admin'), 'api')
            ->postJson("/api/districts/{$this->district->id}/restore")
            ->assertOk();

        $this->assertNotSoftDeleted($this->district);
    }

    public function test_operator_tidak_boleh_memulihkan_district(): void
    {
        $this->district->delete();

        $this->actingAs($this->userWithRole('operator'), 'api')
            ->postJson("/api/districts/{$this->district->id}/restore")
            ->assertForbidden();

        $this->assertSoftDeleted($this->district);
    }

    public function test_restore_ditolak_409_jika_city_induk_masih_terhapus(): void
    {
        $this->district->delete();
        $this->city->delete();

        $this->actingAs($this->userWithRole('admin'), 'api')
            ->postJson("/api/districts/{$this->district->id}/restore")
            ->assertStatus(409);

        $this->assertSoftDeleted($this->district);
    }

    public function test_restore_data_yang_tidak_ada_dibalas_404(): void
    {
        $this->actingAs($this->userWithRole('admin'), 'api')
            ->postJson('/api/cities/999/restore')
            ->assertNotFound();
    }
}
