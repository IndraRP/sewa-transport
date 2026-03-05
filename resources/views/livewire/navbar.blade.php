<div>
    <nav class="navbar navbar-expand-lg fixed-top rounded-2 rounded-md-pill m-md-4 m-3 px-4 py-3 shadow-lg" style="background: linear-gradient(90deg, #000000cc, #004d4dcc); backdrop-filter: blur(10px); transition: all 0.3s ease;">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand fw-semibold fs-4 text-white" href="#">
                Sewa<span style="color:#00bfa6;">Aja</span>
            </a>

            <!-- Toggle Button -->
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <!-- Menu -->
            <div class="navbar-collapse justify-content-end collapse" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item mx-2">
                        <a class="nav-link fw-medium hover-link {{ request()->routeIs("landingpage") ? "active-link" : "text-white" }}" href="{{ route("landingpage") }}">Home</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link fw-medium hover-link {{ request()->routeIs("motor") ? "active-link" : "text-white" }}" href="{{ route("motor") }}">Katalog</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link fw-medium hover-link {{ request()->routeIs("tentang") ? "active-link" : "text-white" }}" href="#">Tentang</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link fw-medium hover-link text-white" href="#" data-bs-toggle="modal" data-bs-target="#kontakModal">
                            Kontak
                        </a>
                    </li>
                    @if (!$login)
                        <li class="nav-item mt-md-0 ms-3 mt-3">
                            <a class="btn btn-outline-light rounded-pill hover-btn px-4 py-2" href="#">Login</a>
                        </li>
                    @endif

                </ul>
            </div>
        </div>
    </nav>

    <!-- MODAL -->
    <div class="modal fade" id="kontakModal" tabindex="-1" aria-labelledby="kontakModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 text-white" style="background-color:#0d0d0d; border-radius: 16px; overflow:hidden;">

                <div class="modal-body p-0">
                    <div class="row g-0">
                        <!-- KIRI -->
                        <div class="col-md-5 d-flex flex-column justify-content-between p-md-5 p-4" style="background-color:#024b40;">
                            <div>
                                <div class="d-flex align-items-center mb-4">
                                    <h2 class="fw-bold fs-4 fs-md-2 mb-0">Kontak <span style="color:#00ff88;">Kami.</span></h2>
                                    <i class="bi bi-x-lg fw-semibold d-flex d-md-none fs-2 mb-0 ms-auto text-white" data-bs-dismiss="modal" aria-label="Close"></i>
                                </div>
                                <div class="mb-4">
                                    <h6 class="text-uppercase text-white-50 fs-7 mb-2">Store Hours</h6>
                                    <p class="fs-7 mb-0">{{ $footer->alamat }}</p>
                                </div>
                                <div>
                                    <h6 class="text-uppercase text-white-50 fs-7 mb-2">Contacts</h6>
                                    <p class="fs-7 mb-0">{{ $footer->teks_email }}<br>{{ $footer->teks_nomor }}</p>
                                </div>
                            </div>

                            <div class="d-flex mt-4 gap-3">
                                <a href="{{ $footer->link_nomor ?? "#" }}" class="fs-5 text-white"><i class="bi bi-telephone"></i></a>
                                <a href="mailto:{{ $footer->teks_email }}" class="fs-5 text-white"><i class="bi bi-envelope"></i></a>
                                <a href="{{ $footer->link_instagram ?? "#" }}" class="fs-5 text-white"><i class="bi bi-instagram"></i></a>
                            </div>
                        </div>

                        <!-- KANAN -->
                        <div class="col-md-7 d-flex flex-column justify-content-center p-md-5 p-4" style="background-color:#121212;">
                            <h5 class="fw-semibold text-uppercase mb-4">Contact Form</h5>
                            <form>
                                <div class="mb-3">
                                    <label for="nama" class="form-label text-white">Nama</label>
                                    <input type="text" class="form-control border-bottom border-secondary rounded-3 bg-transparent px-3 text-white" id="nama" placeholder="Your Name">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label text-white">Email</label>
                                    <input type="email" class="form-control border-bottom border-secondary rounded-3 bg-transparent px-3 text-white" id="email" placeholder="Your Email">
                                </div>
                                <div class="mb-4">
                                    <label for="pesan" class="form-label text-white">Message</label>
                                    <textarea class="form-control border-bottom border-secondary rounded-3 bg-transparent px-3 text-white" id="pesan" rows="3" placeholder="Write your message"></textarea>
                                </div>
                                <button type="button" class="btn fw-bold w-100 py-2" style="background-color:#00ff88; color:#000; border-radius:6px; letter-spacing:1px;">
                                    SEND MESSAGE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-center fs-7 border-0 text-white" style="background-color:#191919;">
                    <small>© {{ date("Y") }} SewaAja. All rights reserved.</small>
                </div>
            </div>
        </div>
    </div>


    <style>
        .fs-7 {
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .fs-7 {
                font-size: 11px;
            }
        }

        .hover-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .hover-link::after {
            content: "";
            position: absolute;
            width: 0%;
            height: 2px;
            left: 0;
            bottom: -4px;
            background-color: #00bfa6;
            transition: width 0.3s ease;
        }

        .hover-link:hover {
            color: #00bfa6 !important;
        }

        .hover-link:hover::after {
            width: 100%;
        }

        /* 🔥 Link aktif (halaman sekarang) */
        .active-link {
            color: #00bfa6 !important;
            font-weight: 600;
        }

        .active-link::after {
            width: 100%;
            content: "";
            position: absolute;
            height: 2px;
            left: 0;
            bottom: -4px;
            background-color: #00bfa6;
        }


        .hover-btn {
            transition: all 0.3s ease;
            border-width: 2px;
        }

        .hover-btn:hover {
            background-color: #cecece;
            color: #000 !important;
            border-color: #e2e2e2;
            box-shadow: 0 0 20px rgba(184, 184, 184, 0.6);
        }
    </style>
</div>
