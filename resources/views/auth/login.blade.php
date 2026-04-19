<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Masuk | Kaiadmin Dashboard</title>
    <meta
        content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
        name="viewport"
    />
    <link
        rel="icon"
        href="assets/img/kaiadmin/favicon.ico"
        type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/plugins.min.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/kaiadmin.min.css')}}" />
    <style>
        /* tambahan styling khusus halaman login */
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1e2f 0%, #2a2a3b 100%);
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            border-radius: 1.25rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.4);
            background-color: #ffffff;
            transition: all 0.2s ease;
            border: none;
        }
        .login-header {
            text-align: center;
            padding: 1.75rem 1.5rem 0.5rem 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        .login-header img {
            max-height: 45px;
            margin-bottom: 1rem;
        }
        .login-header h4 {
            font-weight: 600;
            color: #1a2035;
            margin-bottom: 0.25rem;
        }
        .login-header p {
            color: #6c757d;
            font-size: 0.85rem;
        }
        .login-body {
            padding: 2rem 1.75rem 1.75rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }
        .form-control {
            border-left: none;
            padding-left: 0;
        }
        .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
            border-left: none;
        }
        .input-group:focus-within .input-group-text {
            border-color: #86b7fe;
            background-color: #fff;
            color: #1572e8;
        }
        .btn-login {
            background-color: #1572e8;
            border: none;
            padding: 0.7rem 1rem;
            font-weight: 500;
            font-size: 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background-color: #0a5dc2;
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(21, 114, 232, 0.3);
        }
        .forgot-link, .register-link {
            font-size: 0.85rem;
            text-decoration: none;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: #adb5bd;
            font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e9ecef;
        }
        .divider::before {
            margin-right: 0.75rem;
        }
        .divider::after {
            margin-left: 0.75rem;
        }
        .alert-custom {
            font-size: 0.85rem;
            border-radius: 0.5rem;
            padding: 0.65rem 1rem;
        }
        .back-to-home {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.8rem;
        }
        @media (max-width: 480px) {
            .login-body {
                padding: 1.5rem;
            }
        }
        /* animasi loading pada tombol */
        .btn-loader {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
            margin-right: 0.5rem;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="card login-card">
        <div class="login-header">
            <!-- Logo sama seperti dashboard asli -->
            <img src="assets/img/kaiadmin/logo_light.svg" alt="Logo Kaiadmin" style="filter: brightness(0) invert(0); max-width: 160px;">
            <h4>Selamat Datang</h4>
            <p>Masuk untuk mengakses dashboard Anda</p>
        </div>
        <div class="login-body">
            <!-- Tempat alert/pesan -->
            <div id="loginAlert" style="display: none;" class="alert alert-custom mb-4" role="alert"></div>

            <form id="loginForm" method="POST" action="#">
                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="admin@contoh.com" value="admin@kaiadmin.com" required>
                    </div>
                    <div class="invalid-feedback" id="emailError" style="display: none;">Masukkan email yang valid.</div>
                </div>

                <!-- Kata Sandi -->
                <div class="form-group">
                    <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" value="password123" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-left: none; background: #f8f9fa;">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback" id="passwordError" style="display: none;">Kata sandi harus diisi (minimal 4 karakter).</div>
                </div>

                <!-- Ingat saya & Lupa password -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberCheck">
                        <label class="form-check-label" for="rememberCheck">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="forgot-link text-primary" id="forgotPasswordLink">Lupa kata sandi?</a>
                </div>

                <!-- Tombol masuk -->
                <button type="submit" id="submitBtn" class="btn btn-primary w-100 btn-login">
                    <span id="btnText">Masuk</span>
                    <span id="btnSpinner" style="display: none;"></span>
                </button>

                <!-- Pembatas -->
                <div class="divider">
                    <span>atau masuk dengan</span>
                </div>

                <!-- Tombol sosial media (demo) -->
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary rounded-circle" style="width: 42px; height: 42px;" aria-label="Google">
                        <i class="fab fa-google"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-circle" style="width: 42px; height: 42px;" aria-label="Github">
                        <i class="fab fa-github"></i>
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-circle" style="width: 42px; height: 42px;" aria-label="Microsoft">
                        <i class="fab fa-microsoft"></i>
                    </button>
                </div>

                <div class="back-to-home mt-4">
                    <span class="text-muted">Belum punya akun? </span>
                    <a href="#" class="register-link fw-semibold" id="registerNowLink">Daftar sekarang</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Lupa Kata Sandi (demo) -->
<div class="modal fade" id="forgotModal" tabindex="-1" aria-labelledby="forgotModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotModalLabel">Atur Ulang Kata Sandi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p>Masukkan alamat email Anda, kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
                <input type="email" class="form-control" id="resetEmail" placeholder="nama@contoh.com">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="sendResetLinkBtn">Kirim tautan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daftar (demo) -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registerModalLabel">Buat Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Formulir pendaftaran demo — terintegrasi dengan gaya dashboard.</p>
                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control" placeholder="John Doe">
                </div>
                <div class="mb-3">
                    <label>Alamat Email</label>
                    <input type="email" class="form-control" placeholder="halo@contoh.com">
                </div>
                <div class="mb-3">
                    <label>Kata Sandi</label>
                    <input type="password" class="form-control" placeholder="Buat kata sandi">
                </div>
                <div class="alert alert-info alert-custom mt-2">
                    <i class="fas fa-info-circle me-1"></i> Mode demo: tidak ada pendaftaran sungguhan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary">Daftar</button>
            </div>
        </div>
    </div>
</div>

<!-- JS Dependencies (sama seperti dashboard) -->
<script src="{{asset('assets/js/core/jquery-3.7.1.min.js')}}"></script>
<script src="{{asset('assets/js/core/popper.min.js')}}"></script>
<script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js')}}"></script>
<script src="{{asset('assets/js/plugin/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{asset('assets/js/kaiadmin.min.js')}}"></script>

<script>
    (function() {
        // Fungsi menampilkan alert
        function showAlert(pesan, tipe = 'danger') {
            const alertBox = $('#loginAlert');
            alertBox.removeClass('alert-danger alert-success alert-warning').addClass(`alert-${tipe}`);
            let icon = 'exclamation-triangle';
            if (tipe === 'success') icon = 'check-circle';
            if (tipe === 'info') icon = 'info-circle';
            alertBox.html(`<i class="fas fa-${icon} me-2"></i> ${pesan}`);
            alertBox.fadeIn(200);
            if (tipe !== 'danger') {
                setTimeout(() => alertBox.fadeOut(300), 4000);
            }
        }

        function hideAlert() {
            $('#loginAlert').fadeOut(150);
        }

        // Validasi form
        function validasiForm(email, password) {
            let valid = true;
            const regexEmail = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
            if (!email || !regexEmail.test(email)) {
                $('#emailError').show().text('Masukkan alamat email yang valid.');
                valid = false;
            } else {
                $('#emailError').hide();
            }
            if (!password || password.length < 4) {
                $('#passwordError').show().text('Kata sandi minimal 4 karakter.');
                valid = false;
            } else {
                $('#passwordError').hide();
            }
            return valid;
        }

        // Simulasi proses login (sama seperti demo, dengan teks Indonesia)
        function prosesLogin(email, password, remember) {
            return new Promise((resolve, reject) => {
                setTimeout(() => {
                    // Kredensial demo yang diterima
                    const emailValid = 'admin@kaiadmin.com';
                    const passwordValid = 'password123';
                    if ((email === emailValid && password === passwordValid) || 
                        (email === 'demo@kaiadmin.com' && password === 'demo123') ||
                        (email.includes('@contoh.com') && password === 'contoh123')) {
                        resolve({ success: true, pesan: 'Login berhasil! Mengalihkan ke dashboard...', redirectUrl: 'index.html' });
                    } else {
                        reject({ success: false, pesan: 'Email atau kata sandi salah. Coba: admin@kaiadmin.com / password123' });
                    }
                }, 800);
            });
        }

        // Toggle tampilkan sandi
        $('#togglePassword').on('click', function() {
            const passInput = $('#password');
            const tipe = passInput.attr('type') === 'password' ? 'text' : 'password';
            passInput.attr('type', tipe);
            $(this).find('i').toggleClass('fa-eye-slash fa-eye');
        });

        // Tombol lupa password
        $('#forgotPasswordLink').on('click', function(e) {
            e.preventDefault();
            $('#forgotModal').modal('show');
        });

        // Tombol daftar
        $('#registerNowLink').on('click', function(e) {
            e.preventDefault();
            $('#registerModal').modal('show');
        });

        // Kirim tautan reset (demo)
        $('#sendResetLinkBtn').on('click', function() {
            const resetEmail = $('#resetEmail').val();
            if (!resetEmail || resetEmail.trim() === '') {
                swal("Perhatian", "Harap masukkan alamat email Anda.", "warning");
                return;
            }
            swal("Tautan terkirim", `Jika ${resetEmail} terdaftar, Anda akan menerima email untuk reset kata sandi.`, "success");
            $('#forgotModal').modal('hide');
            $('#resetEmail').val('');
        });

        // Submit form login
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();
            hideAlert();

            const email = $('#email').val().trim();
            const password = $('#password').val();
            const remember = $('#rememberCheck').is(':checked');

            if (!validasiForm(email, password)) {
                showAlert('Perbaiki kesalahan pada form sebelum melanjutkan.', 'danger');
                return;
            }

            const tombol = $('#submitBtn');
            const teksTombol = $('#btnText');
            const spinner = $('#btnSpinner');
            tombol.prop('disabled', true);
            teksTombol.text('Memproses...');
            spinner.css('display', 'inline-block').addClass('btn-loader');
            spinner.html('');

            prosesLogin(email, password, remember)
                .then(res => {
                    if (remember) {
                        localStorage.setItem('rememberedEmail', email);
                    } else {
                        localStorage.removeItem('rememberedEmail');
                    }
                    showAlert(res.pesan, 'success');
                    setTimeout(() => {
                        window.location.href = res.redirectUrl;
                    }, 1200);
                })
                .catch(err => {
                    tombol.prop('disabled', false);
                    teksTombol.text('Masuk');
                    spinner.css('display', 'none').removeClass('btn-loader');
                    showAlert(err.pesan, 'danger');
                    $('.login-card').addClass('animate__animated animate__shake');
                    setTimeout(() => $('.login-card').removeClass('animate__animated animate__shake'), 500);
                });
        });

        // Jika ada email tersimpan dari "Ingat saya"
        const emailTersimpan = localStorage.getItem('rememberedEmail');
        if (emailTersimpan) {
            $('#email').val(emailTersimpan);
            $('#rememberCheck').prop('checked', true);
        }

        // Tombol sosial media (demo)
        $('.btn-outline-secondary').on('click', function(e) {
            e.preventDefault();
            swal("Login Sosial Media", "Ini adalah demo. Integrasikan dengan penyedia OAuth yang sesungguhnya.", "info");
        });

        // Validasi live saat blur
        $('#email, #password').on('blur', function() {
            const emailVal = $('#email').val().trim();
            const passVal = $('#password').val();
            if (emailVal && !/^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/.test(emailVal)) {
                $('#emailError').show().text('Email tidak valid.');
            } else {
                $('#emailError').hide();
            }
            if (passVal && passVal.length < 4 && passVal.length > 0) {
                $('#passwordError').show().text('Kata sandi minimal 4 karakter.');
            } else {
                $('#passwordError').hide();
            }
        });
    })();
</script>

<!-- Pastikan FontAwesome tersedia (jika dari fonts.min.css kurang) -->
<script>
    if (typeof window.FontAwesome === 'undefined') {
        const link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css';
        document.head.appendChild(link);
    }
</script>
</body>
</html>