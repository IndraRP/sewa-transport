<div style="background-color: #000">
    <section class="py-5">
        <div class="container pt-5">
            <div class="row g-4 mt-md-4 mt-2">
                @foreach ($motors as $motor)
                    @php
                        $imagePath = $motor->gambar ? "/" . $motor->gambar : null;

                        if ($imagePath && Storage::disk("public")->exists($imagePath)) {
                            $imageUrl = asset("storage/" . $imagePath);
                        } else {
                            $imageUrl = asset("storage/motors/default.png");
                        }
                    @endphp

                    <div class="col-md-4 col-lg-3">
                        <div class="card motor-card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                <img src="{{ $imageUrl }}" alt="{{ $motor->nama_motor }}" class="card-img-top motor-img">
                                <span class="badge bg-success position-absolute end-0 top-0 m-2 px-3 py-2 shadow-sm">
                                    Stok: {{ $motor->stok }}
                                </span>
                            </div>

                            <div class="card-body text-white">
                                <h5 class="card-title fw-bold text-white">{{ $motor->nama_motor }}</h5>
                                <p class="card-text text-secondary mb-2">{{ $motor->merk }}</p>
                                <h6 class="fw-semibold text-warning">
                                    Rp {{ number_format($motor->harga, 0, ",", ".") }}
                                </h6>
                            </div>

                            <div class="card-footer border-0 bg-transparent pb-4 text-center">
                                <a href="{{ route("DetailMotor", ["id" => $motor->id]) }}" class="btn btn-see hover-btn-see rounded-3 px-4 py-2 text-white shadow-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <style>
        /* === Dark Theme Card === */
        .motor-card {
            transition: all 0.3s ease-in-out;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(180deg, #1a1a1a 0%, #1d1d1d 100%);
        }

        .motor-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 24px rgba(0, 255, 170, 0.15);
        }

        .motor-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            filter: brightness(0.9);
        }

        .motor-card:hover .motor-img {
            transform: scale(1.05);
            filter: brightness(1);
        }

        .hover-btn-see {
            background-color: #075247;
            border: none;
            transition: all 0.3s ease;
        }

        .hover-btn-see:hover {
            background-color: #024b40;
            box-shadow: 0 0 12px rgba(0, 255, 170, 0.4);
        }

        /* === Badge === */
        .badge.bg-success {
            background-color: #024b40 !important;
            color: #ffffff;
            font-weight: 600;
        }
    </style>
</div>
