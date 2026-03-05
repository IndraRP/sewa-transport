<div class="landing" style="background-color: #000">
    <style>
        .hero-section {
            position: relative;
            height: 100vh;
            background:
                linear-gradient(180deg, rgba(16, 16, 16, 0.938), rgba(14, 15, 15, 0.905)),
                url('https://i.pinimg.com/1200x/26/7a/27/267a27312f2617a183c57b5b7722f965.jpg') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            overflow: hidden;
        }

        /* Lapisan tambahan untuk efek visual */
        .hero-section::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at bottom, rgba(0, 191, 166, 0.15), transparent 60%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            padding: 0 20px;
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

        /* --- Animasi elegan --- */
        .animate-fade-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 1s ease forwards;
        }

        .delay-1 {
            animation-delay: 0.3s;
        }

        .delay-2 {
            animation-delay: 0.6s;
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .gambar {
            width: 600px;
            height: 500px;
            object-fit: cover;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .hero-section {
                background-attachment: scroll;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }


            .gambar {
                width: 100%;
                height: 400px;
                object-fit: cover;
            }

            .button-2 {
                width: 100%;
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 1s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }


        .motor-card {
            transition: transform 0.4s ease;
        }

        .motor-card:hover {
            transform: scale(1.03);
        }

        .motor-overlay {
            position: absolute;
            inset: 0;
            background: rgba(24, 32, 32, 0.85);
            /* hijau tosca tua transparan */
            opacity: 0;
            transition: all 0.4s ease;
        }

        .motor-card:hover .motor-overlay {
            opacity: 1;
        }

        .btn-success {
            background-color: #32615a;
            border: none;
        }

        .btn-success:hover {
            background-color: #32615a;
        }
    </style>

    <section class="hero-section d-flex align-items-center justify-content-center text-center text-white">
        <div class="hero-content">
            <h1 class="fw-bold display-4 animate-fade-up mb-3"> {{ $section1->heading }}</h1>
            <p class="lead animate-fade-up delay-1 mb-4">{{ $section1->deskripsi }}</p>
            <a href="#product" class="btn btn-outline-light rounded-pill hover-btn animate-fade-up delay-2 mt-2 px-4 py-2">Mulai Sekarang</a>
        </div>
    </section>

    <style>
        .section-2 {
            background: #0e0f10;
            /* Dark */
            color: white;
            padding: 60px 0;
        }

        .service-list i {
            color: #1abc9c;
            /* Hijau tosca tua */
            margin-right: 8px;
        }

        .stats-box {
            background: #111213;
            padding: 25px 0;
        }

        .stat-item {
            text-align: center;
            padding: 15px 10px;
        }

        .stat-item h3 {
            color: #1abc9c;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .stat-item span {
            font-size: 14px;
            color: #cfcfcf;
        }

        .stat-divider {
            border-right: 2px solid #1abc9c;
        }

        .gambar-sec2 {
            height: 430px;
            width: 100%;
            object-fit: cover;
        }

        /* Animasi Fade */
        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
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


        .testimonial-section {
            background: #000000;
            color: white;
            padding: 60px 0;
        }

        .testimonial-track {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding-bottom: 10px;
        }

        .testimonial-track::-webkit-scrollbar {
            height: 6px;
        }

        .testimonial-track::-webkit-scrollbar-thumb {
            background: #1abc9c;
            border-radius: 10px;
        }

        .testimonial-card {
            min-width: 280px;
            background: #111213;
            border-radius: 14px;
            padding: 25px;
            scroll-snap-align: start;
            transition: transform .3s ease, box-shadow .3s ease;
            border: 1px solid transparent;
        }

        .testimonial-card:hover {
            transform: translateY(-6px);
            border-color: #1abc9c;
            box-shadow: 0 8px 20px rgba(26, 188, 156, 0.25);
        }

        .testimonial-card .name {
            color: #1abc9c;
            font-weight: 600;
        }

        .testimonial-card .stars i {
            color: #1abc9c;
        }


        .gambar-mtr {
            height: 400px;
            object-fit: cover;
        }

        .teks-srv {
            font-size: 14px;
        }

        /* Responsive spacing */
        @media(max-width: 575px) {
            .service-list p {
                font-size: 12px;
            }
        }

        @media(max-width: 768px) {
            .stat-divider {
                border-right: none;
                border-bottom: 2px solid #1abc9c;
                margin-bottom: 15px;
            }

            .gambar-sec2 {
                height: 100%;
                width: 100%;
                object-fit: cover;
            }

            .gambar-mtr {
                height: 300px;
                object-fit: cover;
            }

            .teks-srv {
                font-size: 12px;
            }
        }
    </style>

    <section class="section2 text-white">
        <div class="container pt-5">
            <div class="row align-items-center">

                <div class="col-md-5 text-center">
                    <img src="https://i.pinimg.com/736x/09/54/fe/0954fe5bcfca138e1cfbfe10a8da52a2.jpg" class="img-fluid gambar-sec2 rounded">
                </div>

                <div class="col-md-7 mt-md-0 fade-in mb-md-0 mt-md-4 mb-5 mt-5" id="serviceSection">
                    <h2 class="fw-bold fs-4 fs-md-3">{{ $section2->heading }}</h2>
                    <p class="text-secondary teks-srv">
                        {{ $section2->deskripsi }}
                    </p>

                    <div class="row service-list mt-3">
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

            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                    } else {
                        entry.target.classList.remove("visible"); // buat animasi balik saat scroll naik
                    }
                });
            }, {
                threshold: 0.2
            });

            document.querySelectorAll(".fade-in").forEach(el => observer.observe(el));
        });
    </script>


    <section class="stats-box mb-5 pb-5">
        <div class="container">
            <div class="row text-white">

                <div class="col-md-3 stat-item stat-divider">
                    <h3>{{ $section2->happy_clients }}+</h3>
                    <span>Happy Clients</span>
                </div>

                <div class="col-md-3 stat-item stat-divider">
                    <h3>{{ $section2->completed_projects }} +</h3>
                    <span>Completed Projects</span>
                </div>

                <div class="col-md-3 stat-item stat-divider">
                    <h3>{{ $section2->product_sold }}+</h3>
                    <span>Products Sold</span>
                </div>

                <div class="col-md-3 stat-item">
                    <h3>{{ $section2->year_experience }}+</h3>
                    <span>Years of Experience</span>
                </div>

            </div>
        </div>
    </section>

    <section class="p-md-5 mt-md-0 mt-5 p-3 text-white" id="product" style="background-color: #000;">
        <div class="container">
            <h2 class="mb-3 text-center" data-aos="fade-up">List Motor</h2>
            <p class="mx-md-5 mb-md-5 teks-srv mx-2 mb-4 text-center">
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Eveniet consequuntur labore commodi ex vitae fuga quas debitis libero earum ipsa ipsam quo, officia quae cupiditate nemo facilis aut sed nostrum.
            </p>

            <div class="row g-4" id="motorList">
                @foreach ($motors as $i => $motor)
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $i * 200 }}">
                        <div class="motor-card position-relative rounded-4 overflow-hidden">

                            {{-- Gambar --}}
                            <img src="{{ asset("storage/" . $motor->gambar) }}" class="gambar-mtr w-100 rounded-4" alt="{{ $motor->nama_motor }}">

                            <div class="motor-overlay d-flex flex-column justify-content-center align-items-center p-4 text-center">

                                {{-- Nama --}}
                                <h5>{{ $motor->merk }} {{ $motor->nama_motor }}</h5>

                                {{-- Deskripsi --}}
                                <p class="mb-3">
                                    {{ \Illuminate\Support\Str::words($motor->deskripsi, 10, "...") }}
                                </p>

                                {{-- Tombol --}}
                                <a href="/DetailMotor/{{ $motor->id }}" class="btn btn-success px-4 py-2">Pesan Sekarang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex align-items-center justify-content-center mt-1">
                <a href="/Motor">
                    <button class="rounded-3 mt-4 border border-white px-5 py-2 text-white" style="background-color: #024b40">
                        Lihat Selengkapnya
                    </button>
                </a>
            </div>

        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });
    </script>

    @php
        $testimonials = [["text" => "Motor bersih dan mulus, proses cepat banget! Tinggal kirim lokasi, motor langsung diantar. Recommended!", "name" => "Dimas Pratama", "stars" => 5], ["text" => "Pelayanan ramah, harga masuk akal dan unitnya terawat. Selalu jadi langganan kalau ke Bali.", "name" => "Rere Yolanda", "stars" => 5], ["text" => "Ada banyak pilihan motor, mulai dari matic sampai sport. Kondisinya bener-bener terawat.", "name" => "Bagus Setiawan", "stars" => 4.5], ["text" => "Fast response dan CS sabar banget jelasin. Pokoknya pelayanan terbaik!", "name" => "Ika Rahma", "stars" => 5]];
    @endphp


    <section class="testimonial-section">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">Apa Kata Pelanggan?!</h2>
            <p class="text-secondary mb-5 text-center">Kepercayaan Anda adalah prioritas kami.</p>

            <div class="testimonial-track">

                @foreach ($testimonials as $t)
                    <div class="testimonial-card mt-3">
                        <p>"{{ $t["text"] }}"</p>

                        <div class="stars mt-3">
                            @php
                                $fullStars = floor($t["stars"]);
                                $hasHalf = $t["stars"] - $fullStars >= 0.5;
                            @endphp

                            @for ($i = 0; $i < $fullStars; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor

                            @if ($hasHalf)
                                <i class="bi bi-star-half"></i>
                            @endif
                        </div>

                        <p class="name mt-2">– {{ $t["name"] }}</p>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <script>
        // Efek saat discroll
        window.addEventListener("scroll", function() {
            const reveals = document.querySelectorAll(".reveal");
            for (let i = 0; i < reveals.length; i++) {
                const windowHeight = window.innerHeight;
                const elementTop = reveals[i].getBoundingClientRect().top;
                const revealPoint = 100;

                if (elementTop < windowHeight - revealPoint) {
                    reveals[i].classList.add("active");
                }
            }
        });
    </script>

</div>
