<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    /**
     * Daftar Kota
     *
     * Mengembalikan kota per halaman (10 data) diurutkan berdasarkan kode. Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    /**
     * Daftar Kota per Provinsi
     *
     * Mengembalikan kota di satu provinsi, 10 data per halaman. Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    /**
     * Tambah Kota
     *
     * Menambahkan kota baru. Hanya untuk admin dan operator.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city))->response()->setStatusCode(201);
    }

    /**
     * Detail Kota
     *
     * Menampilkan satu kota beserta provinsinya. Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    /**
     * Ubah Kota
     *
     * PUT wajib lengkap, PATCH boleh sebagian. Hanya untuk admin dan operator.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Hapus Kota
     *
     * Kota yang masih punya kecamatan tidak bisa dihapus. Hanya untuk admin dan operator.
     */
    #[Response(409, 'Kota masih memiliki kecamatan', type: 'array{message: string}')]
    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan Kota
     *
     * Memulihkan kota yang sudah dihapus. Hanya untuk admin.
     */
    #[Response(404, 'Data tidak ditemukan atau tidak sedang terhapus', type: 'array{message: string}')]
    #[Response(409, 'Provinsi induknya sudah dihapus', type: 'array{message: string}')]
    public function restore(int $id)
    {
        // onlyTrashed: 404 jika tidak ada atau masih aktif
        $city = City::onlyTrashed()->findOrFail($id);

        abort_unless(Province::whereKey($city->province_id)->exists(), 409, 'Province is deleted.');

        $city->restore();

        return new CityResource($city);
    }
}
