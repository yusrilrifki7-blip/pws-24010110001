<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\District;
use App\Models\City;

class DistrictController extends Controller
{
    /**
     * Daftar Kecamatan
     *
     * Mengembalikan kecamatan per halaman (10 data) diurutkan berdasarkan kode. Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    /**
     * Daftar Kecamatan per Kota
     *
     * Mengembalikan kecamatan di satu kota, 10 data per halaman. Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function byCity(City $city)
    {
        return DistrictResource::collection($city->districts()->orderBy('code')->paginate(10));
    }

    /**
     * Tambah Kecamatan
     *
     * Menambahkan kecamatan baru. Hanya untuk admin dan operator.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))->response()->setStatusCode(201);
    }

    /**
     * Detail Kecamatan
     *
     * Menampilkan satu kecamatan beserta kotanya. Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    /**
     * Ubah Kecamatan
     *
     * PUT wajib lengkap, PATCH boleh sebagian. Hanya untuk admin dan operator.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Hapus Kecamatan
     *
     * Data dihapus secara soft delete. Hanya untuk admin dan operator.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan Kecamatan
     *
     * Memulihkan kecamatan yang sudah dihapus. Hanya untuk admin.
     */
    #[Response(404, 'Data tidak ditemukan atau tidak sedang terhapus', type: 'array{message: string}')]
    #[Response(409, 'Kota induknya sudah dihapus', type: 'array{message: string}')]
    public function restore(int $id)
    {
        // onlyTrashed: 404 jika tidak ada atau masih aktif
        $district = District::onlyTrashed()->findOrFail($id);

        abort_unless(City::whereKey($district->city_id)->exists(), 409, 'City is deleted.');

        $district->restore();

        return new DistrictResource($district);
    }
}
