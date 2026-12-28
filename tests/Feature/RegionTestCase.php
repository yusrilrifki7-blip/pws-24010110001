<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Data awal bersama untuk test city, district, restore, dan audit log. */
abstract class RegionTestCase extends TestCase
{
    use RefreshDatabase;

    protected Province $province;

    protected City $city;

    protected District $district;

    protected function setUp(): void
    {
        parent::setUp();

        // Log dari data awal jangan masuk ke log asli
        $this->captureLog('api');
        $this->captureLog('audit');

        $this->province = Province::create(['code' => 'NTB', 'name' => 'Nusa Tenggara Barat']);
        $this->city = City::create(['province_id' => $this->province->id, 'code' => '52.71', 'name' => 'Mataram']);
        $this->district = District::create(['city_id' => $this->city->id, 'code' => '52.71.01', 'name' => 'Ampenan']);
    }

    protected function userWithRole(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }
}
