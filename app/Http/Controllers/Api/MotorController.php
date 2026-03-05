<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index()
    {
        $motors = Motor::orderBy('id')->get();

        $motors->transform(function ($motor) {

            $default = 'motors/default.png';

            // GAMBAR 1
            $gambarPath = $motor->gambar && Storage::disk('public')->exists($motor->gambar)
                ? $motor->gambar
                : $default;

            $motor->gambar = asset('storage/' . $gambarPath);

            // GAMBAR 2
            $gambar2Path = $motor->gambar2 && Storage::disk('public')->exists($motor->gambar2)
                ? $motor->gambar2
                : $default;

            // dd($gambar2Path);

            $motor->gambar2 = asset('storage/' . $gambar2Path);

            return $motor;
        });

        // dd($motors);

        return response()->json([
            'status' => true,
            'data' => $motors,
        ]);
    }

    public function view($id)
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'status' => false,
                'message' => 'Data motor tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $motor,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_motor' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|string',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|string',  // base64 string
            'gambar2' => 'nullable|string', // base64 string
        ]);

        $fileName1 = null;
        $fileName2 = null;


        $fileName1 = $this->saveBase64Image($request->gambar);
        $fileName2 = $this->saveBase64Image($request->gambar2);

        $motor = Motor::create([
            'nama_motor' => $request->nama_motor,
            'merk' => $request->merk,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'gambar' => $fileName1,
            'gambar2' => $fileName2,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data motor berhasil ditambahkan',
            'data' => $motor
        ]);
    }

    public function update(Request $request, $id)
    {
        $motor = Motor::find($id);

        if (!$motor) {
            return response()->json([
                'status' => false,
                'message' => 'Data motor tidak ditemukan',
            ], 404);
        }


        // $data = $request->all();
        // dd($data);

        $request->validate([
            'nama_motor' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|string',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|string',   // base64
            'gambar2' => 'nullable|string',  // base64
        ]);

        // Jika ada gambar baru, hapus gambar lama lalu simpan yang baru
        if ($request->gambar && str_contains($request->gambar, 'base64')) {
            if ($motor->gambar && Storage::disk('public')->exists($motor->gambar)) {
                Storage::disk('public')->delete($motor->gambar);
            }
            $motor->gambar = $this->saveBase64Image($request->gambar);
        }

        if ($request->gambar2 && str_contains($request->gambar2, 'base64')) {
            if ($motor->gambar2 && Storage::disk('public')->exists($motor->gambar2)) {
                Storage::disk('public')->delete($motor->gambar2);
            }
            $motor->gambar2 = $this->saveBase64Image($request->gambar2);
        }

        // Update field normal
        $motor->nama_motor = $request->nama_motor;
        $motor->merk = $request->merk;
        $motor->deskripsi = $request->deskripsi;
        $motor->status = $request->status;
        $motor->harga = $request->harga;
        $motor->save();

        return response()->json([
            'status' => true,
            'message' => 'Data motor berhasil diperbarui',
            'data' => $motor
        ]);
    }

    private function saveBase64Image($base64, $oldPath = null)
    {
        if (!$base64 || !str_starts_with($base64, 'data:image')) {
            return $oldPath;
        }

        // Hapus gambar lama
        if ($oldPath && file_exists(storage_path("app/public/" . $oldPath))) {
            unlink(storage_path("app/public/" . $oldPath));
        }

        // Pisahkan metadata dan base64 data
        [$meta, $data] = explode(';base64,', $base64);
        $extension = explode('/', explode(':', $meta)[1])[1];

        $fileName = uniqid() . '.' . $extension;
        $filePath = "motors/" . $fileName;

        file_put_contents(
            storage_path("app/public/" . $filePath),
            base64_decode($data)
        );

        return $filePath;
    }


    public function delete($id)
    {
        try {
            $motor = Motor::findOrFail($id);

            // Hapus file gambar jika ada
            if ($motor->gambar && Storage::disk('public')->exists($motor->gambar)) {
                Storage::disk('public')->delete($motor->gambar);
            }

            if ($motor->gambar2 && Storage::disk('public')->exists($motor->gambar2)) {
                Storage::disk('public')->delete($motor->gambar2);
            }

            // Hapus data motor dari database
            $motor->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Data motor dan gambar berhasil dihapus',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Data motor tidak ditemukan',
            ], 404);
        }
    }
}
