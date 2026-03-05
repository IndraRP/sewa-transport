<div class="p-md-5 p-3 text-white" style="background-color: #06322ac5">
    <style>
        .footer-link {
            position: relative;
            text-decoration: none;
            color: white;
        }

        .footer-link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -3px;
            width: 0%;
            height: 2px;
            background-color: white;
            transition: width 0.3s ease;
        }

        .footer-link:hover::after {
            width: 100%;
        }
    </style>


    <div class="row px-md-5 px-0">
        <div class="col-12 col-md-4">
            <a class="navbar-brand fw-semibold fs-4 text-white" href="#">
                Sewa<span style="color:#00bfa6;">Aja</span>
            </a>

            <p class="mt-3">{{ $footer->alamat }}</p>

            <p class="mt-md-5 mt-3">PT Sewa Aja Dulu, All Rights Reserved</p>
        </div>

        <div class="col-12 col-md-3 d-block">
            <p class="fs-5 mt-md-2 mt-4">Media</p>

            <div class="fs-6 d-flex align-items-center mt-2">
                <i class="bi bi-person-circle me-2"></i>
                <a href="{{ $footer->link_user ?? "#" }}" class="footer-link">
                    {{ $footer->teks_user }}
                </a>
            </div>

            <div class="fs-6 d-flex align-items-center mt-2">
                <i class="bi bi-telephone me-2"></i>
                <a href="{{ $footer->link_nomor ?? "#" }}" class="footer-link">
                    {{ $footer->teks_nomor }}
                </a>
            </div>

            <div class="fs-6 d-flex align-items-center mt-2">
                <i class="bi bi-instagram me-2"></i>
                <a href="{{ $footer->link_instagram ?? "#" }}" class="footer-link">
                    {{ $footer->teks_instagram }}
                </a>
            </div>

            <div class="fs-6 d-flex align-items-center mt-2">
                <i class="bi bi-envelope me-2"></i>
                <a href="mailto:{{ $footer->teks_email }}" class="footer-link">
                    {{ $footer->teks_email }}
                </a>
            </div>
        </div>

        <div class="col-12 col-md-5 mt-md-0 mt-5">
            <iframe width="100%" height="200" style="border:0;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src="{{ $footer->google_maps }}">
            </iframe>
        </div>
    </div>

</div>
