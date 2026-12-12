<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Daily Mart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #47A5FF;
            --accent-hover: #2E95FA;
            --accent-active: #1D86EE;
            --ink: #000000;
            --muted: #4C5055;
            --surface: #FFFFFF;
            --brand-orange: #FF8F00;
            --page-bg: #EEF3F8;
            --border: #D2DCE6;
            --error-bg: #FCE8EB;
            --error-text: #8A243B;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: clamp(16px, 3vw, 40px);
            background:
                radial-gradient(circle at 15% 15%, rgba(71, 165, 255, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 88% 88%, rgba(255, 143, 0, 0.08) 0%, transparent 42%),
                var(--page-bg);
            color: var(--ink);
            font-family: 'Roboto', system-ui, -apple-system, sans-serif;
            font-weight: 400;
            line-height: 1.5;
        }

        .login-card {
            width: 100%;
            max-width: 1120px;
            min-height: min(650px, calc(100vh - 64px));
            display: grid;
            grid-template-columns: 55fr 45fr;
            background: var(--surface);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 20px 48px rgba(15, 23, 42, 0.08),
                0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .login-media {
            position: relative;
            min-width: 0;
            min-height: 100%;
            background: #141A21;
            overflow: hidden;
        }

        .login-media-bg {
            position: absolute;
            inset: -6px;
            z-index: 0;
            overflow: hidden;
        }

        .login-media-bg img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: 64% center;
            filter: blur(1px);
            transform: scale(1.02);
        }

        .login-media-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                linear-gradient(
                    90deg,
                    rgba(10, 15, 22, 0.78) 0%,
                    rgba(10, 15, 22, 0.56) 50%,
                    rgba(10, 15, 22, 0.22) 100%
                ),
                linear-gradient(
                    180deg,
                    rgba(10, 15, 22, 0.12) 0%,
                    rgba(10, 15, 22, 0.28) 55%,
                    rgba(10, 15, 22, 0.62) 100%
                );
            pointer-events: none;
        }

        .login-media-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            text-align: left;
            padding: clamp(32px, 4.5vw, 56px);
            color: var(--surface);
        }

        .brand-accent {
            width: 40px;
            height: 3.5px;
            margin-bottom: 16px;
            border-radius: 999px;
            background: var(--brand-orange);
        }

        .brand-title {
            margin: 0;
            font-family: 'Montserrat', system-ui, sans-serif;
            font-weight: 700;
            font-size: clamp(2.1rem, 3.1vw, 2.7rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: var(--surface);
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.35);
        }

        .brand-title-accent {
            color: var(--accent);
        }

        .brand-subtitle {
            margin: 12px 0 0;
            max-width: 30ch;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 1.05rem;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.96);
            text-shadow: 0 1px 10px rgba(0, 0, 0, 0.35);
        }

        .brand-tagline {
            margin: 8px 0 0;
            max-width: 34ch;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
            font-size: 0.92rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.80);
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.3);
        }

        .login-panel {
            position: relative;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(28px, 5vw, 52px) clamp(24px, 4vw, 48px);
            background:
                radial-gradient(circle at 100% 0%, rgba(71, 165, 255, 0.14) 0%, rgba(71, 165, 255, 0.04) 36%, transparent 62%),
                radial-gradient(circle at 0% 100%, rgba(255, 143, 0, 0.08) 0%, transparent 48%),
                linear-gradient(165deg, #FFFFFF 0%, #F8FBFF 58%, #EEF6FF 100%);
        }

        .login-form-wrap {
            width: 100%;
            max-width: 380px;
        }

        .store-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            margin-bottom: 18px;
            border-radius: 11px;
            background: rgba(71, 165, 255, 0.15);
            border: 1px solid rgba(71, 165, 255, 0.32);
            border-bottom: 2.5px solid var(--brand-orange);
            color: var(--ink);
        }

        .login-heading {
            margin: 0;
            font-family: 'Montserrat', system-ui, sans-serif;
            font-weight: 700;
            font-size: clamp(1.55rem, 2.2vw, 1.85rem);
            line-height: 1.25;
            color: var(--ink);
        }

        .login-subheading {
            margin: 6px 0 26px;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
            font-size: 0.92rem;
            color: var(--muted);
        }

        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 0.925rem;
            color: var(--muted);
        }

        .input-control {
            width: 100%;
            height: 46px;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
            font-size: 1rem;
            line-height: 1.4;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3.5px rgba(71, 165, 255, 0.35);
        }

        .input-control[aria-invalid="true"] {
            border-color: var(--error-text);
        }

        .password-wrap {
            position: relative;
            width: 100%;
        }

        .password-wrap .input-control {
            padding-right: 48px;
        }

        .password-wrap .input-control::-ms-reveal,
        .password-wrap .input-control::-ms-clear {
            display: none;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 6px;
            z-index: 2;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            padding: 0;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .toggle-password:hover {
            background: rgba(71, 165, 255, 0.16);
            color: var(--ink);
        }

        .toggle-password:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
            color: var(--ink);
        }

        .toggle-password .icon-eye {
            display: block;
            flex-shrink: 0;
            pointer-events: none;
        }

        .toggle-password .icon-eye[hidden],
        .toggle-password .icon-eye.is-hidden,
        .toggle-password[aria-pressed="false"] .icon-eye-closed,
        .toggle-password[aria-pressed="true"] .icon-eye-open {
            display: none !important;
        }

        .error-message {
            margin: 8px 0 0;
            padding: 10px 12px;
            border-radius: 8px;
            background: var(--error-bg);
            color: var(--error-text);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 400;
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .submit-button {
            width: 100%;
            min-height: 48px;
            margin-top: 8px;
            padding: 12px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--accent);
            color: var(--ink);
            font-family: 'Roboto', system-ui, sans-serif;
            font-weight: 500;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.08s ease;
        }

        .submit-button:hover {
            background: var(--accent-hover);
        }

        .submit-button:active {
            background: var(--accent-active);
            transform: translateY(1px);
        }

        .submit-button:focus-visible {
            outline: 2.5px solid var(--ink);
            outline-offset: 2px;
            box-shadow: 0 0 0 5px rgba(71, 165, 255, 0.45);
        }

        @media (max-width: 860px) {
            body {
                padding: 16px;
                align-content: start;
            }

            .login-card {
                min-height: 0;
                grid-template-columns: 1fr;
                border-radius: 16px;
            }

            .login-media {
                min-height: 190px;
            }

            .login-media-bg img {
                object-position: 62% 45%;
            }

            .login-media-content {
                padding: 24px 20px;
            }

            .brand-accent {
                margin-bottom: 12px;
            }

            .brand-title {
                font-size: 1.7rem;
            }

            .brand-subtitle {
                margin-top: 8px;
                font-size: 0.94rem;
            }

            .brand-tagline {
                margin-top: 6px;
                font-size: 0.84rem;
            }

            .login-panel {
                padding: 26px 20px 30px;
            }

            .store-badge {
                width: 42px;
                height: 42px;
                margin-bottom: 14px;
            }

            .login-subheading {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <section class="login-media" aria-label="Identitas Daily Mart">
            <div class="login-media-bg" aria-hidden="true">
                <img src="{{ asset('images/minimarket-interior.webp') }}"
                     alt="">
            </div>
            <div class="login-media-overlay" aria-hidden="true"></div>

            <div class="login-media-content">
                <span class="brand-accent" aria-hidden="true"></span>
                <h1 class="brand-title">Daily <span class="brand-title-accent">Mart</span></h1>
                <p class="brand-subtitle">Kelola stok dan transaksi minimarket</p>
                <p class="brand-tagline">Barang, pengadaan, stok gudang, dan kasir dalam satu sistem operasional.</p>
            </div>
        </section>

        <section class="login-panel" aria-labelledby="judul-masuk">
            <div class="login-form-wrap">
                <div class="store-badge" aria-hidden="true">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l1.5-5h15L21 9"/>
                        <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                        <path d="M5 11.5V20h14v-8.5"/>
                        <path d="M9.5 20v-5.5h5V20"/>
                    </svg>
                </div>

                <h2 class="login-heading" id="judul-masuk">Masuk</h2>
                <p class="login-subheading">Masuk dengan akun petugas atau owner.</p>

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="field">
                        <label for="username">Username</label>
                        <input id="username"
                               class="input-control"
                               type="text"
                               name="username"
                               value="{{ old('username') }}"
                               autocomplete="username"
                               maxlength="45"
                               required
                               @error('username') aria-invalid="true" aria-describedby="error-username" @enderror>
                        @error('username')
                            <p class="error-message" id="error-username" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input id="password"
                                   class="input-control"
                                   type="password"
                                   name="password"
                                   autocomplete="current-password"
                                   required
                                   @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>
                            <button type="button"
                                    id="toggle-password"
                                    class="toggle-password"
                                    aria-label="Tampilkan password"
                                    aria-controls="password"
                                    aria-pressed="false"
                                    title="Tampilkan password">
                                <svg id="icon-eye-open" class="icon-eye icon-eye-open" width="20" height="20" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                                <svg id="icon-eye-closed" class="icon-eye icon-eye-closed is-hidden" width="20" height="20" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden>
                                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                    <path d="M4 4l16 16"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="error-message" id="error-password" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="submit-button">Masuk</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        (() => {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const iconOpen = document.getElementById('icon-eye-open');
            const iconClosed = document.getElementById('icon-eye-closed');

            if (!passwordInput || !toggleButton || !iconOpen || !iconClosed) return;

            const syncToggleState = (showPassword) => {
                passwordInput.type = showPassword ? 'text' : 'password';

                toggleButton.setAttribute('aria-pressed', String(showPassword));
                toggleButton.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
                toggleButton.title = showPassword ? 'Sembunyikan password' : 'Tampilkan password';

                iconOpen.classList.toggle('is-hidden', showPassword);
                iconClosed.classList.toggle('is-hidden', !showPassword);

                if (showPassword) {
                    iconOpen.setAttribute('hidden', '');
                    iconClosed.removeAttribute('hidden');
                } else {
                    iconOpen.removeAttribute('hidden');
                    iconClosed.setAttribute('hidden', '');
                }
            };

            syncToggleState(passwordInput.type === 'text');

            toggleButton.addEventListener('click', () => {
                syncToggleState(passwordInput.type === 'password');
            });
        })();
    </script>
</body>
</html>
