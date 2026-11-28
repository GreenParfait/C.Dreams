<?php

namespace App\Http\Controllers;

use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProvinceController extends Controller
{
    public function index(Request $request)
    {
        $provinces = Province::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($request->sort_by, ['code', 'name', 'created_at']),
                fn ($q) => $q->orderBy($request->sort_by, $request->sort_dir === 'desc' ? 'desc' : 'asc'),
                fn ($q) => $q->orderBy('code', 'asc')
            )
            ->paginate($request->integer('per_page', 10));

        return response()->json($provinces);
    }

    public function store(Request $request)
    {
       $data = $request->validate([
            'code' => 'required|string|regex:/^[0-9]+$/|max:10|unique:provinces,code',
            'name' => 'required|string|max:255|unique:provinces,name',
        ]);

        $province = Province::create($data);

        return response()->json($province, 201);
    }

    public function show(Province $province)
    {
        return response()->json($province);
    }

    public function update(Request $request, Province $province)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]+$/', 'max:10', Rule::unique('provinces', 'code')->ignore($province->id)],
            'name' => ['required', 'string', 'max:255', Rule::unique('provinces', 'name')->ignore($province->id)],
        ]);

        $province->update($data);

        return response()->json($province);
    }

    public function destroy(Province $province)
    {
        if ($province->cities()->exists()) {
            return response()->json([
                'message' => 'Provinsi tidak dapat dihapus karena masih memiliki data kota/kabupaten.',
            ], 422);
        }

        $province->delete();

        return response()->json(['message' => 'Provinsi berhasil dihapus']);
    }
}