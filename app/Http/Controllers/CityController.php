<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $cities = City::query()
            ->with('province:id,uuid,code,name')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%")
                      ->orWhereHas('province', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->province_uuid, function ($query, $provinceUuid) {
                $query->whereHas('province', fn ($pq) => $pq->where('uuid', $provinceUuid));
            })
            ->when($request->type, function ($query, $type) {
                $query->where('type', $type);
            })
            ->when(
                in_array($request->sort_by, ['code', 'type', 'name', 'created_at']),
                fn ($q) => $q->orderBy($request->sort_by, $request->sort_dir === 'desc' ? 'desc' : 'asc'),
                fn ($q) => $q->orderBy('code', 'asc')
            )
            ->paginate($request->integer('per_page', 10));

        return response()->json($cities);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'province_uuid' => 'required|string|exists:provinces,uuid',
            'code'          => 'required|string|regex:/^[0-9]+$/|max:10|unique:cities,code',
            'type'          => ['required', Rule::in(['kota', 'kabupaten'])],
            'name'          => 'required|string|max:255',
        ]);

        $province = Province::where('uuid', $data['province_uuid'])->firstOrFail();

        $city = City::create([
            'province_id' => $province->id,
            'code'        => $data['code'],
            'type'        => $data['type'],
            'name'        => $data['name'],
        ]);

        return response()->json($city->load('province:id,uuid,code,name'), 201);
    }

    public function show(City $city)
    {
        return response()->json($city->load('province:id,uuid,code,name'));
    }

    public function update(Request $request, City $city)
    {
        $data = $request->validate([
            'province_uuid' => 'required|string|exists:provinces,uuid',
            'code'          => ['required', 'string', 'regex:/^[0-9]+$/', 'max:10', Rule::unique('cities', 'code')->ignore($city->id)],
            'type'          => ['required', Rule::in(['kota', 'kabupaten'])],
            'name'          => 'required|string|max:255',
        ]);

        $province = Province::where('uuid', $data['province_uuid'])->firstOrFail();

        $city->update([
            'province_id' => $province->id,
            'code'        => $data['code'],
            'type'        => $data['type'],
            'name'        => $data['name'],
        ]);

        return response()->json($city->load('province:id,uuid,code,name'));
    }

    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'Kota/Kabupaten tidak dapat dihapus karena masih memiliki data kecamatan.',
            ], 422);
        }

        $city->delete();

        return response()->json(['message' => 'Kota/Kabupaten berhasil dihapus']);
    }
}