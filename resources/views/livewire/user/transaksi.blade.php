<div class="min-vh-100">
    <style>
        .gradient-left {
            position: fixed;
            top: 0;
            left: 0;
            width: 1100px;
            height: 100%;
            background: radial-gradient(ellipse at left, #024b409f, #024b4064, transparent 60%);
            /* z-index: 1; */
            z-index: -1;
            pointer-events: none;
        }

        .gradient-right {
            position: fixed;
            top: 0;
            right: 0;
            width: 1100px;
            height: 100%;
            background: radial-gradient(ellipse at right, #024b409f, #024b4064, transparent 60%);
            /* z-index: 1; */
            z-index: -1;
            pointer-events: none;
        }


        .name-container,
        .calendar-container,
        .time-container {
            background: #161616;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
        }

        .month-title {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Calendar */
        .calendar th {
            padding-bottom: 10px;
            font-weight: 500;
            color: #b0b0b0;
        }

        .calendar td {
            padding: 12px;
            text-align: center;
            cursor: pointer;
            color: #ccc;
            font-size: 15px;
            transition: 0.2s;
            border-radius: 10px;
        }

        .calendar td:hover {
            background-color: rgba(15, 133, 120, 0.3);
        }

        .calendar td.active {
            background-color: #0f8578;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(15, 133, 120, 0.5);
        }

        /* Time Slot */
        .time-slot {
            background: #1d1d1d;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            cursor: pointer;
            font-size: 15px;
            transition: 0.2s;
            color: #b0b0b0
        }

        .time-slot:hover {
            background-color: rgba(15, 133, 120, 0.25);
        }

        .time-slot.active {
            background-color: #0f8578;
            border-color: #0f8578;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 0 10px rgba(15, 133, 120, 0.5);
        }

        /* Schedule Summary */
        .schedule-box {
            background-color: #0f8578;
            padding: 20px;
            border-radius: 14px;
            margin-top: 25px;
            box-shadow: 0 0 12px rgba(15, 133, 120, 0.4);
            color: white;
        }

        /* Buttons */
        .btn-next {
            background-color: #0f8578;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: 0.2s;
        }

        .btn-next:hover {
            background-color: #0d6b60;
        }

        .btn-outline-light {
            border-radius: 10px;
            padding: 6px 14px;
        }
    </style>

    <style>
        .dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            margin: 0 2px;
            background: white;
            border-radius: 50%;
            animation: blink 1.4s infinite both;
        }

        .dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes blink {

            0%,
            80%,
            100% {
                opacity: 0.2;
            }

            40% {
                opacity: 1;
            }
        }
    </style>


    <div class="gradient-left"></div>
    <div class="gradient-right"></div>

    <section class="container" style="margin-top: 150px;">
        <div class="d-flex justify-content-center">
            <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='%236c757d'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-decoration-none" style="color: #efefef64" href="/">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-decoration-none" style="color: #efefef64" href="/Motor">Motor</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Transaksi</li>
                </ol>
            </nav>
        </div>

        <div class="name-container mt-4">
            <div class="d-md-flex d-block">
                <div class="w-100 mb-3">
                    <p class="mb-2 text-white">Nama Penyewa</p>
                    <input type="text" placeholder="John Doe" wire:model.defer="nama" required class="w-100 form-control border-secondary mt-2 rounded p-2 text-white" style="background-color:#1d1d1d;">
                </div>

                <div class="w-100 mb-3 ms-3">
                    <p class="mb-2 text-white">Nomor KTP</p>
                    <input type="number" placeholder="0456788988889" wire:model.defer="ktp" required class="w-100 form-control border-secondary mt-2 rounded p-2 text-white" style="background-color:#1d1d1d;">
                </div>
            </div>

            <div class="d-md-flex d-block">
                <div class="w-100 mb-3">
                    <p class="mb-2 text-white">Alamat</p>
                    <input type="text" placeholder="Jl. Danau Ranau No 768, Sawojajar, Kec Kedungkandang Malang, Jawa Timur" required wire:model.defer="alamat" class="w-100 form-control border-secondary mt-2 rounded p-2 text-white" style="background-color:#1d1d1d;">
                </div>

                <div class="w-100 mb-3 ms-3">
                    <p class="mb-2 text-white">Foto KTP</p>
                    <input type="file" wire:model.defer="foto_ktp" class="w-100 form-control border-secondary mt-2 rounded p-2 text-white" required style="background-color:#1d1d1d;">
                </div>
            </div>
        </div>


        <div class="py-4" x-data="{
            startTime: null,
            endTime: null,
        
            selectTime(time) {
                // Klik pertama - set start
                if (!this.startTime) {
                    this.startTime = time;
                    return;
                }
        
                // Klik kedua - set end
                if (!this.endTime) {
                    if (time > this.startTime) {
                        this.endTime = time;
                    } else {
                        // Jika klik jam sebelum start, jadikan start baru
                        this.startTime = time;
                    }
                    return;
                }
        
                // Klik ketiga - reset
                this.startTime = time;
                this.endTime = null;
            },
        
            isActive(time) {
                if (!this.startTime) return false;
        
                // Jika hanya ada start time
                if (!this.endTime) {
                    return time === this.startTime;
                }
        
                // Jika ada range, aktifkan semua jam di antara start dan end (inclusive)
                return time >= this.startTime && time <= this.endTime;
            },
        
            getSelectedRange() {
                if (!this.startTime) return 'Jam Sewa';
                if (!this.endTime) return this.startTime;
                return this.startTime + ' - ' + this.endTime;
            }
        }">
            <div class="row g-4">
                <!-- Calendar -->
                <div class="col-md-5">
                    <div class="calendar-container">
                        <h5 class="mb-3 text-white">Pilih Tanggal Sewa</h5>

                        <div class="mb-3">
                            <p class="mb-2 text-white">Tanggal Sewa</p>
                            <input type="date" wire:model.live="tanggal_sewa" class="form-control border-secondary mt-2 rounded p-3 text-white" style="background-color:#1d1d1d;">
                        </div>

                        <div class="schedule-box mt-4">
                            <h5 class="fw-bold">Booking Details</h5>
                            <div class="d-flex justify-content-between mt-2">
                                <span id="selected-date">
                                    {{ $tanggal_sewa ? \Carbon\Carbon::parse($tanggal_sewa)->format("d/m/Y") : "Tanggal Sewa" }}
                                </span>

                                <span id="selected-time" x-text="getSelectedRange()">
                                    Jam Sewa
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span>🔔 Notify me 1 day earlier</span>
                                <input type="checkbox">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Time Picker -->
                <div class="col-md-7">
                    <div class="time-container">
                        <input type="hidden" x-model="startTime" wire:model="selected_time">
                        <input type="hidden" x-model="endTime" wire:model="end_time">

                        <h4 class="fw-bold mb-3 text-white">Pilih Jam Sewa</h4>

                        <div id="time-slots">
                            @forelse ($this->availableTimes as $t)
                                <div class="time-slot" :class="{ 'active': isActive('{{ $t["start"] }}') }" wire:key="slot-{{ $t["start"] }}" @click="selectTime('{{ $t["start"] }}')">
                                    {{ $t["label"] }}
                                </div>
                            @empty
                                <p class="text-secondary">
                                    {{ $tanggal_sewa ? "Tidak ada jam tersedia" : "Silakan pilih tanggal terlebih dahulu" }}
                                </p>
                            @endforelse
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button class="btn btn-outline-light">Back</button>
                            <button class="btn-next" data-bs-toggle="modal" data-bs-target="#confirmModal" x-bind:disabled="!startTime || !endTime">
                                Buat Pesanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- MODAL KONFIRMASI PESANAN -->
    <div wire:ignore.self class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #1d1d1d; color:white;">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <p><strong>Nama Penyewa:</strong> {{ $nama }}</p>
                    <p><strong>Nomor KTP:</strong> {{ $ktp }}</p>
                    <p><strong>Alamat:</strong> {{ $alamat }}</p>

                    <hr>

                    <p><strong>Tanggal Sewa:</strong>
                        {{ $tanggal_sewa ? \Carbon\Carbon::parse($tanggal_sewa)->format("d/m/Y") : "-" }}
                    </p>

                    <p><strong>Jam Sewa:</strong>
                        @if ($selected_time && $end_time)
                            {{ $selected_time }} - {{ $end_time }}
                        @else
                            -
                        @endif
                    </p>


                    <p><strong>Motor:</strong> {{ $motor->nama_motor }}</p>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="button" wire:click="Transaksi" class="btn btn-success">
                        Konfirmasi Pesanan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('close-modal', () => {
            const modal = bootstrap.Modal.getInstance(document.getElementById('confirmModal'));
            modal.hide();
        });
    </script>

</div>
