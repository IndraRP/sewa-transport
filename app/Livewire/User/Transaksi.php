<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Motor;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class Transaksi extends Component
{
    use WithFileUploads; // <-- WAJIB
    public $motor;
    public $motorId;
    public $tanggal_sewa;
    public $selected_time;
    public $tanggal_kembali;

    public $nama;
    public $ktp;
    public $alamat;
    public $foto_ktp;
    public $start_time = null;
    public $end_time = null;


    public function mount($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }


        $this->motorId = $id;
        $this->motor = Motor::findOrFail($id);
        $this->tanggal_sewa = null;
        $this->selected_time = null;
    }

    // Computed property
    public function getAvailableTimesProperty()
    {
        // User belum pilih tanggal → tidak tampilkan slot
        if (!$this->tanggal_sewa) {
            return [];
        }

        // Jika user belum pilih tanggal kembali → otomatis jadikan sama dengan tanggal sewa
        $startDate = $this->tanggal_sewa;
        $endDate   = $this->tanggal_kembali ?: $this->tanggal_sewa;

        // Hanya generate jam untuk tanggal pertama
        // Hanya generate jam untuk tanggal pertama
        $times = [];
        for ($h = 9; $h < 21; $h++) {
            $start = sprintf("%02d:00:00", $h);
            $end   = sprintf("%02d:00:00", $h + 1);

            $slotStart = $startDate . ' ' . $start;
            $slotEnd   = $startDate . ' ' . $end;

            $times[] = [
                "label"     => sprintf("%02d:00", $h),
                "start"     => $start,
                "end"       => $end,
                "slotStart" => $slotStart,
                "slotEnd"   => $slotEnd,
            ];
        }

        // Cari booking yang overlap (tanggal mulai-selesai)
        $bookings = Transaction::where('motor_id', $this->motorId)
            ->whereDate('tanggal_sewa', '<=', $endDate)
            ->whereDate('tanggal_kembali', '>=', $startDate)
            ->get();

        logger("USER RENTAL RANGE: {$startDate} s/d {$endDate}");

        $available = [];

        foreach ($times as $slot) {
            $slotStart = strtotime($slot["slotStart"]);
            $slotEnd   = strtotime($slot["slotEnd"]);
            $isBlocked = false;

            foreach ($bookings as $b) {

                // Untuk booking yang bukan hari pertama user → BLOCK SEMUA JAM
                if ($startDate < $b->tanggal_kembali && $endDate > $b->tanggal_sewa) {
                    // full day overlap
                    $isBlocked = true;
                    break;
                }

                // LOGIKA JAM untuk hari pertama
                $bookingStart = strtotime($b->tanggal_sewa . ' ' . ($b->jam_sewa ?? "00:00:00"));
                $bookingEnd   = strtotime($b->tanggal_kembali . ' ' . ($b->jam_kembali ?? "23:59:59"));

                // Jika slot jam overlap
                if ($slotStart < $bookingEnd && $slotEnd > $bookingStart) {
                    $isBlocked = true;
                    break;
                }
            }

            if (!$isBlocked) {
                $available[] = $slot;
            }
        }

        return $available;
    }

    public function Transaksi()
    {
        $this->validate([
            "nama"          => "required|string|min:3",
            "ktp"           => "required|numeric",
            "alamat"        => "required|string",
            "foto_ktp"      => "nullable|image|max:2048",
            "tanggal_sewa"  => "required|date",
            "selected_time" => "required",
            "end_time"      => "required",
        ]);

        // Cek apakah slot masih tersedia
        $isBooked = Transaction::where('motor_id', $this->motorId)
            ->whereDate('tanggal_sewa', $this->tanggal_sewa)
            ->where(function ($q) {
                $q->whereBetween('jam_sewa', [$this->selected_time, $this->end_time])
                    ->orWhereBetween('jam_kembali', [$this->selected_time, $this->end_time]);
            })
            ->exists();


        if ($isBooked) {
            session()->flash('error', 'Jam ini sudah dibooking orang lain!');
            return;
        }

        $fotoPath = null;
        if ($this->foto_ktp) {
            $filename = 'ktp_' . time() . '.' . $this->foto_ktp->getClientOriginalExtension();
            $fotoPath = $this->foto_ktp->storeAs(
                'ktp',     // folder dalam storage/app/public
                $filename, // nama file
                'public'   // disk
            );
        }


        // Simpan ke database
        Transaction::create([
            "motor_id"        => $this->motorId,
            "user_id" => auth()->id(),
            "nama_penyewa"    => $this->nama,
            "no_ktp"             => $this->ktp,
            "alamat"          => $this->alamat,
            "file_ktp"        => $fotoPath,
            "tanggal_sewa"    => $this->tanggal_sewa,
            "jam_sewa"        => $this->selected_time,
            "jam_sewa"        => $this->selected_time,
            "jam_kembali"     => $this->end_time,
            "total_biaya"     => 0, // nanti bisa dihitung otomatis
            "status"          => "pending",
        ]);

        // Tutup modal (trigger JS)
        $this->dispatch('close-modal');

        session()->flash('success', 'Booking berhasil dibuat!');
    }



    public function render()
    {
        return view('livewire.user.transaksi')
            ->extends('layouts.app')
            ->section('content');
    }
}
