<?php

namespace Tests\Feature;

class CityApiTest extends RegionTestCase
{
    public function test_tamu_tidak_boleh_mengakses_city_dan_district(): void
    {
        $this->getJson('/api/cities')->assertUnauthorized();
        $this->getJson('/api/districts')->assertUnauthorized();
        $this->postJson('/api/cities', [])->assertUnauthorized();
        $this->deleteJson("/api/districts/{$this->district->id}")->assertUnauthorized();
    }

    public function test_user_biasa_boleh_membaca_tetapi_tidak_boleh_menulis_city(): void
    {
        $this->actingAs($this->userWithRole('user'), 'api');

        $this->getJson('/api/cities')->assertOk()->assertJsonCount(1, 'data');
        $this->postJson('/api/cities', ['province_id' => $this->province->id, 'code' => '52.72', 'name' => 'Bima'])
            ->assertForbidden();
        $this->patchJson("/api/cities/{$this->city->id}", ['name' => 'X'])->assertForbidden();
        $this->deleteJson("/api/cities/{$this->city->id}")->assertForbidden();

        $this->assertDatabaseMissing('cities', ['code' => '52.72']);
    }

    public function test_operator_bisa_menambah_city_dan_dibalas_201(): void
    {
        $this->actingAs($this->userWithRole('operator'), 'api')
            ->postJson('/api/cities', ['province_id' => $this->province->id, 'code' => '52.72', 'name' => 'Bima'])
            ->assertCreated()
            ->assertJsonPath('data.code', '52.72');
    }

    public function test_city_yang_masih_punya_district_tidak_bisa_dihapus(): void
    {
        $this->actingAs($this->userWithRole('admin'), 'api')
            ->deleteJson("/api/cities/{$this->city->id}")
            ->assertStatus(409);

        $this->assertNotSoftDeleted($this->city);
    }
}
