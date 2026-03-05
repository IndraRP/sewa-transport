<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();
        return response()->json([
            'status' => true,
            'data' => $users,
        ]);
    }

    public function view($id)
    {
        $users = User::find($id);

        if (!$users) {
            return response()->json([
                'status' => false,
                'message' => 'Data motor tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $users,
        ]);
    }

    public function update(Request $request, $id)
    {
        $users = User::find($id);

        if (!$users) {
            return response()->json([
                'status' => false,
                'message' => 'Data motor tidak ditemukan',
            ], 404);
        }

        // Update field normal
        $users->name = $request->name;
        $users->email = $request->email;
        $users->no_telp = $request->no_telp;
        $users->role = $request->role;
        $users->alamat = $request->alamat;
        $users->save();

        return response()->json([
            'status' => true,
            'message' => 'Data motor berhasil diperbarui',
            'data' => $users
        ]);
    }

    public function store(Request $request)
    {
        $users = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'role' => $request->role,
            'alamat' => $request->alamat,
            'password' => Hash::make('SewaSekarang12345!'),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data motor berhasil ditambahkan',
            'data' => $users
        ]);
    }

    public function delete($id)
    {
        try {
            $users = User::findOrFail($id);
            // Hapus data motor dari database
            $users->delete();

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

    public function login(Request $request)
    {
        // validasi input
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // cari user berdasarkan email
        $user = User::where('email', $validated['email'])->first();

        // jika user tidak ada atau password salah
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            // respon standar untuk auth gagal
            return response()->json([
                'status' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // hapus token lama (opsional) atau beri token baru
        // $user->tokens()->delete(); // uncomment jika mau revoke token lama

        $tokenName = 'api-token';
        $token = $user->createToken($tokenName)->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}
