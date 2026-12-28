<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use App\Http\Requests\ProvinceRequest;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class ProvinceController extends Controller
{
    /**
     * Daftar Province
     * 
     * Mengembalikan province per halaman (10 data) diurutkan berdasarkan id. Boleh dipakai semua user yang login (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor Halaman', type: 'int', default: 1)]
    // Menampilkan semua data provinsi
    public function index()
    {
        return ProvinceResource::collection(
            Province::orderBy('id')->paginate(10)
        );
    }

    /**
     * Tambah Province
     *
     * Hanya untuk admin.
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return (new ProvinceResource($province))->response()->setStatusCode(201);
    }

    /**
     * Detail Province
     *
     * Boleh dipakai semua user yang login (admin, operator, user).
     */
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Ubah Province
     *
     * PUT wajib lengkap, PATCH boleh sebagian. Hanya untuk admin.
     */
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    /**
     * Hapus Province
     *
     * Provinsi yang masih punya kota tidak bisa dihapus. Hanya untuk admin.
     */
    #[Response(409, 'Provinsi masih memiliki kota', type: 'array{message: string}')]
    public function destroy(Province $province)
    {
        abort_if($province->cities()->exists(), 409, 'Province still has cities.');

        $province->delete();

        return response()->noContent();
    }
}