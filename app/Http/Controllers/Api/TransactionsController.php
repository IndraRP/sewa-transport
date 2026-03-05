<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'         => 'required',
            'motor_id'        => 'required',
            'nama_penyewa'    => 'required',
            'no_ktp'          => 'nullable',
            'tanggal_sewa'    => 'required|date',
            'jam_sewa'        => 'required',
            'tanggal_kembali' => 'required|date',
            'jam_kembali'     => 'required',
            'alamat'          => 'nullable',
            'file_ktp'        => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors(),
            ], 422);
        }

        // 🟢 Handle upload KTP Base64
        $fileName = null;
        if ($request->file_ktp) {
            $base64 = $request->file_ktp;

            // Cek apakah valid base64 (ada "data:image/...")
            if (preg_match('/^data:image\/(\w+);base64,/', $base64, $type)) {
                $image = substr($base64, strpos($base64, ',') + 1);
                $image = str_replace(' ', '+', $image);
                $extension = strtolower($type[1]); // png, jpg, jpeg, etc
                $fileName = Str::random(20) . '.' . $extension;

                Storage::disk('public')->put("ktp/" . $fileName, base64_decode($image));
            }
        }

        // Cek tabrakan (motor sedang disewa)
        $isBooked = Transaction::where('motor_id', $request->motor_id)
            ->whereIn('status', ['pending', 'berlangsung']) // pending & berlangsung dianggap sudah dipesan
            ->where(function ($q) use ($request) {
                $q->whereBetween('tanggal_sewa', [$request->tanggal_sewa, $request->tanggal_kembali])
                    ->orWhereBetween('tanggal_kembali', [$request->tanggal_sewa, $request->tanggal_kembali])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('tanggal_sewa', '<=', $request->tanggal_sewa)
                            ->where('tanggal_kembali', '>=', $request->tanggal_kembali);
                    });
            })
            ->exists();

        if ($isBooked) {
            return response()->json([
                'status' => false,
                'message' => 'Motor sedang disewa pada tanggal tersebut'
            ], 409);
        }

        // Insert transaksi → status pending
        $transaksi = Transaction::create([
            'user_id'         => $request->user_id,
            'motor_id'        => $request->motor_id,
            'nama_penyewa'    => $request->nama_penyewa,
            'no_ktp'          => $request->no_ktp,
            'tanggal_sewa'    => $request->tanggal_sewa,
            'jam_sewa'        => $request->jam_sewa,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jam_kembali'     => $request->jam_kembali,
            'total_biaya'     => $request->total_biaya,
            'status'          => 'pending',
            'file_ktp'        => $fileName,
            'alamat'          => $request->alamat,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Transaksi berhasil dibuat...',
            'data' => $transaksi
        ], 201);
    }

    public function jamTersedia(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'tanggal'  => 'required|date',
        ]);

        $motorId = $request->motor_id;
        $tanggal = $request->tanggal;

        // Jam operasional
        $jamMulai = 8;  // 08:00
        $jamSelesai = 21; // 21:00

        // Semua jam (08-20)
        $allHours = [];
        for ($i = $jamMulai; $i < $jamSelesai; $i++) {
            $allHours[] = sprintf("%02d:00", $i);
        }

        // Cari booking yang overlap tanggal tersebut
        $bookings = Transaction::where('motor_id', $motorId)
            ->whereDate('tanggal_sewa', '<=', $tanggal)
            ->whereDate('tanggal_kembali', '>=', $tanggal)
            ->get();

        $blocked = [];

        foreach ($bookings as $book) {
            $startDate = $book->tanggal_sewa;       // tanggal mulai booking
            $endDate   = $book->tanggal_kembali;    // tanggal berakhir booking

            $startHour = (int) substr($book->jam_sewa, 0, 2);
            $endHour   = (int) substr($book->jam_kembali, 0, 2);

            if ($tanggal == $startDate && $tanggal == $endDate) {
                // BOOKING DALAM 1 HARI
                for ($i = $startHour; $i <= $endHour; $i++) {
                    $blocked[] = sprintf("%02d:00", $i);
                }
            } elseif ($tanggal == $startDate) {
                // HARI MULAI
                for ($i = $startHour; $i < $jamSelesai; $i++) {
                    $blocked[] = sprintf("%02d:00", $i);
                }
            } elseif ($tanggal == $endDate) {
                // HARI SELESAI
                for ($i = $jamMulai; $i <= $endHour; $i++) {
                    $blocked[] = sprintf("%02d:00", $i);
                }
            } else {
                // HARI TENGAH → FULL BLOCK
                foreach ($allHours as $h) {
                    $blocked[] = $h;
                }
            }
        }

        // Hilangkan duplikat
        $blocked = array_values(array_unique($blocked));

        // Jam tersedia
        $available = array_values(array_diff($allHours, $blocked));

        return response()->json([
            'success'       => true,
            'tanggal'       => $tanggal,
            'motor_id'      => $motorId,
            'jam_available' => $available,
            'jam_blocked'   => $blocked
        ]);
    }
}
