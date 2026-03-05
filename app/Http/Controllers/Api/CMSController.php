<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Livewire\Footer;
use App\Models\Footers;
use App\Models\Motor;
use App\Models\Section1;
use App\Models\Section2;
use Symfony\Component\HttpFoundation\Request;

class CMSController extends Controller
{
    public function index()
    {
        $section1 = Section1::orderBy('id')->get();
        $section2 = Section2::orderBy('id')->get();
        $motors = Motor::orderBy('id')->limit(3)->get();
        $motors10 = Motor::orderBy('id')->limit(10)->get();

        $motors10->transform(function ($motor) {
            $gambar = $motor->gambar;

            if (!$gambar || !\Storage::disk('public')->exists($gambar)) {
                $motor->gambar = 'motors/default.png';
            }

            return $motor;
        });


        return response()->json([
            'status' => true,
            'section1' => $section1,
            'section2' => $section2,
            'motors'   => $motors,
            'motors_10' => $motors10
        ]);
    }

    public function indexSection1()
    {
        $section1 = Section1::orderBy('id')->get();

        return response()->json([
            'status' => true,
            'data' => $section1,
        ]);
    }

    public function indexSection2()
    {
        $section2 = Section2::orderBy('id')->get();

        return response()->json([
            'status' => true,
            'data' => $section2,
        ]);
    }

    public function viewSection1($id)
    {
        $section1 = Section1::find($id);

        if (!$section1) {
            return response()->json([
                'status' => false,
                'message' => 'Data Section 1 tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $section1,
        ]);
    }

    public function viewSection2($id)
    {
        $section2 = Section2::find($id);

        if (!$section2) {
            return response()->json([
                'status' => false,
                'message' => 'Data Section 2 tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $section2,
        ]);
    }

    public function updateSection1(Request $request, $id)
    {
        $section = Section1::find($id);

        if (!$section) {
            return response()->json([
                'status' => false,
                'message' => 'Section1 tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'image' => 'nullable|string',
        ]);

        // Jika ada base64 image dikirim → simpan file
        if ($request->image) {
            // Kalau ada base64 -> upload baru lalu hapus lama
            $validated['image'] = $this->saveBase64Image($request->image, $section->image);
        } elseif ($request->image === null) {
            // Kalau user menghapus gambar -> hapus file lama
            if ($section->image && file_exists(storage_path("app/public/" . $section->image))) {
                unlink(storage_path("app/public/" . $section->image));
            }
            $validated['image'] = null;
        }


        $section->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Section1 berhasil diperbarui',
            'section1' => $section
        ]);
    }

    public function updateSection2(Request $request, $id)
    {
        $section = Section2::find($id);

        if (!$section) {
            return response()->json([
                'status' => false,
                'message' => 'Section2 tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'image' => 'nullable|string',
            'heading' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'list_1' => 'nullable|string',
            'list_2' => 'nullable|string',
            'list_3' => 'nullable|string',
            'list_4' => 'nullable|string',
            'list_5' => 'nullable|string',
            'list_6' => 'nullable|string',
            'list_7' => 'nullable|string',
            'list_8' => 'nullable|string',
            'happy_clients' => 'nullable|numeric',
            'completed_projects' => 'nullable|numeric',
            'product_sold' => 'nullable|numeric',
            'year_experience' => 'nullable|numeric',
        ]);

        // Jika ada base64 image dikirim → simpan file
        if ($request->image) {
            $validated['image'] = $this->saveBase64Image($request->image, $section->image);
        } elseif ($request->image === null) {
            if ($section->image && file_exists(storage_path("app/public/" . $section->image))) {
                unlink(storage_path("app/public/" . $section->image));
            }
            $validated['image'] = null;
        }

        $section->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Section2 berhasil diperbarui',
            'section2' => $section
        ]);
    }

    private function saveBase64Image($base64, $oldPath = null)
    {
        if (!$base64 || !str_starts_with($base64, 'data:image')) {
            return $oldPath;
        }

        // Hapus file lama
        if ($oldPath && file_exists(storage_path("app/public/" . $oldPath))) {
            unlink(storage_path("app/public/" . $oldPath));
        }

        // Pisahkan metadata + data
        [$meta, $data] = explode(';base64,', $base64);
        $extension = explode('/', explode(':', $meta)[1])[1];

        $fileName = uniqid() . '.' . $extension;
        $filePath = "gambar_landing/" . $fileName;

        file_put_contents(
            storage_path("app/public/" . $filePath),
            base64_decode($data)
        );

        return $filePath;
    }

    public function footer()
    {
        $footer = Footers::orderBy('id')->get();

        return response()->json([
            'status' => true,
            'data' => $footer,
        ]);
    }

    public function footerView($id)
    {
        $footer = Footers::find($id);

        if (!$footer) {
            return response()->json([
                'status' => false,
                'message' => 'Data Footer tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $footer,
        ]);
    }

    public function editFooter(Request $request, $id)
    {
        $footer = Footers::find($id);

        if (!$footer) {
            return response()->json([
                'status' => false,
                'message' => 'Footer tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'alamat' => 'required|string',
            'teks_user' => 'required|string',
            'teks_instagram' => 'nullable|string',
            'teks_nomor' => 'nullable|string',
            'teks_email' => 'nullable|string',
            'google_maps' => 'nullable|string',
        ]);

        $footer->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Footer berhasil diperbarui',
            'section2' => $footer
        ]);
    }
}
