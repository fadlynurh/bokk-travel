<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index()
    {
        return response()->json(Armada::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_armada' => 'required',
            'tipe' => 'required',
            'kapasitas' => 'required|integer',
            'plat_nomor' => 'required'
        ]);

        $armada = Armada::create($validated);

        return response()->json([
            'message' => 'Armada berhasil ditambahkan',
            'data' => $armada
        ], 201);
    }

    public function show($id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Armada tidak ditemukan'], 404);
        }

        return response()->json($armada, 200);
    }

    public function update(Request $request, $id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Armada tidak ditemukan'], 404);
        }

        $armada->update($request->all());

        return response()->json([
            'message' => 'Armada berhasil diupdate',
            'data' => $armada
        ], 200);
    }

    public function destroy($id)
    {
        $armada = Armada::find($id);

        if (!$armada) {
            return response()->json(['message' => 'Armada tidak ditemukan'], 404);
        }

        $armada->delete();

        return response()->json(['message' => 'Armada berhasil dihapus'], 200);
    }
}
