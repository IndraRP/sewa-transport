<div class="container my-5">

    <div class="gradient-left"></div>
    <div class="gradient-right"></div>

    <style>
        .img_motor {
            width: 100%;
            height: 550px;
            object-fit: cover;
            border-radius: 10px;
        }

        .utama {
            margin: 120px 25px;
        }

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

        /* Warna icon & hover */
        .service-list p {
            transition: all .3s ease;
            cursor: pointer;
        }

        .service-list p:hover {
            color: #1abc9c;
            /* hijau tosca */
            transform: translateX(4px);
        }

        .service-list i {
            color: #1abc9c;
            transition: .3s ease;
        }

        .service-list p:hover i {
            transform: scale(1.3);
        }

        .service-list i {
            color: #1abc9c;
            margin-right: 8px;
        }

        @media(max-width: 575px) {
            .img_motor {
                width: 100%;
                height: 300px;
                object-fit: cover;
                border-radius: 10px;
            }
        }
    </style>

    <section class="d-block d-md-flex utama align-items-center pt-4">
        <div class="w-100">
            <img src="{{ asset("storage/" . $motor->gambar) }}" alt="{{ $motor->nama_motor }}" class="img_motor">
        </div>

        <div class="w-100 ps-md-5 py-5 pe-0">
            <h3 class="mb-3 text-white">{{ $motor->nama_motor }}</h3>
            <p class="fs-4 text-white">{{ $motor->merk }}</p>
            <p class="text-white">{{ $motor->deskripsi }}</p>
            <h4 class="text-warning mt-2">
                Rp {{ number_format($motor->harga, 0, ",", ".") }} <span class="fs-6 text-white">Per Hari</span>
            </h4>
            <div>
                <a href="{{ route("Transaksi", ["id" => $motor->id]) }}">
                    <button class="rounded-3 mt-4 border border-white px-5 py-2 text-white" style="background-color: #024b40">
                        Pesan Sekarang
                    </button>
                </a>
            </div>
        </div>
    </section>

    <section class="d-block d-md-flex utama align-items-center pt-4">
        <div class="w-100">
            <h3 class="mb-3 text-white">Fasilitas</h3>
            <p class="text-white">Kami menyediakan layanan sewa motor dengan kondisi unit terawat, proses cepat, harga terjangkau, dan siap diantar ke lokasi Anda.</p>

            <div class="row service-list mt-3 pt-4 text-white">
                <div class="col-6">
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_1 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_2 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_3 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_4 }}</p>
                </div>
                <div class="col-6">
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_5 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_6 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_7 }}</p>
                    <p><i class="bi bi-check-circle-fill me-2"></i> {{ $section2->list_8 }}</p>
                </div>
            </div>
        </div>

        <div class="w-100">
            <img src="{{ asset("storage/" . $motor->gambar2) }}" alt="{{ $motor->nama_motor }}" class="img_motor">
        </div>
    </section>

    <section class="py-5">
        <div class="text-white">
            <h2 class="fw-bold mb-4 text-center">Temukan Motor Lainnya</h2>

            <div class="d-flex overflow-auto pb-3" style="gap: 20px;">
                @foreach ($motors as $motor)
                    @php
                        $imagePath = $motor->gambar ? "/" . $motor->gambar : null;

                        if ($imagePath && Storage::disk("public")->exists($imagePath)) {
                            $imageUrl = asset("storage/" . $imagePath);
                        } else {
                            $imageUrl = asset("storage/motors/default.png");
                        }
                    @endphp

                    <div class="position-relative flex-shrink-0" style="width: 250px; height: 200px; border-radius: 10px; overflow: hidden;">
                        <img src="{{ $imageUrl }}" alt="{{ $motor->nama_motor }}" class="w-100 h-100 object-fit-cover transition">

                        <!-- Overlay detail saat hover -->
                        <div class="position-absolute w-100 h-100 bg-dark d-flex flex-column justify-content-center align-items-center hover-overlay start-0 top-0 bg-opacity-75 text-white opacity-0 transition">
                            <h5 class="fw-bold">{{ $motor->nama_motor }}</h5>
                            <a href="{{ route("DetailMotor", ["id" => $motor->id]) }}" class="rounded-3 text-decoration-none mt-2 border border-white px-4 py-1 text-white" style="background-color: #024b40">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <style>
        .object-fit-cover {
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .transition {
            transition: all 0.5s ease;
        }

        .hover-overlay {
            transition: opacity 0.5s ease;
        }

        .position-relative:hover img {
            transform: scale(1.1);
        }

        .position-relative:hover .hover-overlay {
            opacity: 1 !important;
        }

        /* Optional: hide scrollbar (Chrome & Edge) */
        .overflow-auto::-webkit-scrollbar {
            height: 8px;
        }

        .overflow-auto::-webkit-scrollbar-thumb {
            background-color: #dfdfdf;
            border-radius: 4px;
        }
    </style>


</div>
