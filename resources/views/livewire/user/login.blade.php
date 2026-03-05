<div>
    <style>
        /* Background Wrapper */
        .login-wrapper {
            min-height: 100vh;
            background: url('https://i.pinimg.com/736x/11/dd/8b/11dd8b86e63fdd63e930c40168552e48.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Main Glass Container */
        .login-container {
            width: 100%;
            max-width: 950px;
            background: rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(18px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Left Section */
        .login-left {
            flex: 1;
            background: rgba(0, 0, 0, 0.15);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            backdrop-filter: blur(12px);
        }

        /* Right Section */
        .login-right {
            flex: 1;
            padding: 50px;
            background: rgba(0, 0, 0, 0.55);
        }

        /* Inputs */
        .login-input {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #fff;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.95rem;
            transition: 0.25s ease;
        }


        .login-input:focus {
            border-color: #00caae;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 166, 0.2);
        }

        /* Button */
        .login-btn {
            background-color: #00caae;
            color: #000;
            border-radius: 12px;
            transition: 0.3s ease-in-out;
        }

        .login-btn:hover {
            background-color: #00dfc0;
            transform: translateY(-1px);
        }

        /* Password Eye Icon */
        .toggle-eye {
            position: absolute;
            top: 40px;
            right: 15px;
            cursor: pointer;
        }

        /* Text Color Accent */
        .text-tosca {
            color: #00caae;
        }

        .fs-7 {
            font-size: 13px;
        }

        /* ========================================= */
        /*          RESPONSIVE SETTINGS              */
        /* ========================================= */

        @media (max-width: 992px) {
            .login-container {
                max-width: 720px;
            }
        }

        @media (max-width: 768px) {
            .login-wrapper {
                min-height: 100vh;
            }

            .login-container {
                flex-direction: column;
            }

            .login-left {
                padding: 35px;
                text-align: center;
            }

            .login-right {
                padding: 35px;
            }

            .fs-7 {
                font-size: 11px;
            }
        }

        @media (max-width: 500px) {
            .login-left h1 {
                font-size: 1.8rem;
            }

            .login-right h3 {
                font-size: 1.4rem;
            }

            .login-input {
                font-size: 0.85rem;
            }

            .login-btn {
                font-size: 0.9rem;
            }
        }


        .login-input {
            background: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.18) !important;
            color: #fff !important;
        }

        .login-input:focus {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #fff !important;
            border-color: #00caae !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 166, 0.2) !important;
        }
    </style>


    <div class="login-wrapper d-flex align-items-center justify-content-center pt-md-5 pt-0">
        <div class="login-container rounded-4 d-block d-md-flex mt-md-5overflow-hidden mt-md-5 mt-0 shadow-lg">

            <!-- LEFT SECTION -->
            <div class="login-left d-none d-md-flex flex-column justify-content-center p-5 text-white">
                <h1 class="fw-bold mb-3">Let’s Get Started</h1>
                <p class="fs-7 opacity-75">
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                    Vestibulum a ultricies augue placerat viverra pharetra.
                </p>
            </div>

            <!-- RIGHT SECTION -->
            <div wire:ignore.self class="login-right bg-dark position-relative p-md-5 p-4">

                <h3 class="fw-semibold mb-4 text-white">Sign In</h3>

                <form wire:submit.prevent="login" wire:ignore.self>
                    <!-- Email -->
                    <div class="mb-4">
                        <label class="text-white-50 mb-1">Email</label>
                        <input type="email" wire:model="email" class="form-control login-input" required placeholder="Enter your email">
                        @error("email")
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="position-relative mb-4">
                        <label class="text-white-50 mb-1">Password</label>
                        <input type="password" wire:model="password" id="password" required class="form-control login-input" placeholder="Enter password">
                        <span class="toggle-eye" onclick="togglePassword()">
                            <i class="bi bi-eye-slash text-white-50"></i>
                        </span>
                        @error("password")
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn login-btn w-100 fw-semibold position-relative py-2" wire:loading.attr="disabled">

                        <span wire:loading.remove wire:target="login">
                            Sign In
                        </span>

                        <span wire:loading wire:target="login">
                            <div class="spinner-border spinner-border-sm"></div>
                            Checking...
                        </span>

                    </button>


                    @if (session()->has("error"))
                        <small class="text-danger">{{ session("error") }}</small>
                    @endif

                </form>


                <div class="d-flex">
                    <p class="text-white-50 fs-7 ms-auto mt-3 text-center">
                        <a href="#" class="text-tosca fw-semibold">Forgot Password</a>
                    </p>
                </div>
                <p class="text-white-50 fs-7 text-center">
                    Not registered yet?
                    <a href="#" class="text-tosca fw-semibold">Create Account</a>
                </p>

            </div>
        </div>
    </div>

    <!-- ================== JS Toggle Password ================== -->
    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.querySelector(".toggle-eye i");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>

</div>
