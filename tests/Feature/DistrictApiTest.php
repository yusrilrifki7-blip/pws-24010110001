<?php

namespace Tests\Feature;

class DistrictApiTest extends RegionTestCase
{
    public function test_operator_bisa_menambah_district_dan_dibalas_201(): void
    {
        $this->actingAs($this->userWithRole('operator'), 'api')
            ->postJson('/api/districts', ['city_id' => $this->city->id, 'code' => '52.71.02', 'name' => 'Mataram'])
            ->assertCreated()
            ->assertJsonPath('data.city_id', $this->city->id);
    }

    public function test_user_biasa_tidak_boleh_menghapus_district(): void
    {
        $this->actingAs($this->userWithRole('user'), 'api')
            ->deleteJson("/api/districts/{$this->district->id}")
            ->assertForbidden();

        $this->assertNotSoftDeleted($this->district);
    }

    public function test_daftar_district_per_city_hanya_berisi_district_kota_itu(): void
    {
        $this->actingAs($this->userWithRole('user'), 'api')
            ->getJson("/api/cities/{$this->city->id}/districts")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', '52.71.01');
    }
}
