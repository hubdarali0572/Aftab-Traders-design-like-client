<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/others/logo.png') }}">
    <title>Login | Aftab Traders</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        :root {
            --slate:      #9ca4b7;   /* main theme colour */
            --slate-edge: #7f8ca3;
            --slate-deep: #2c3350;
            --slate-mid:  #4d5876;
            --mist:       #eaedf1;
            --paper:      #f7f8fb;
            --bulb:       #f5b94a;
            --danger:     #b3261e;
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }

        body {
            font-family: 'Manrope', 'Segoe UI', Tahoma, sans-serif;
            font-size: 14px;
            color: var(--slate-mid);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background:
                radial-gradient(900px 500px at 12% 8%, rgba(255,255,255,.35), transparent 60%),
                radial-gradient(700px 500px at 90% 95%, rgba(44,51,80,.22), transparent 60%),
                var(--slate);
        }

        /* ---------- Card ---------- */
        .card {
            width: 100%;
            max-width: 380px;
            background: var(--paper);
            border: 1px solid var(--slate-edge);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(44,51,80,.55);
        }

        /* ---------- Name header (above the form) ---------- */
        .head {
            position: relative;
            padding: 78px 30px 26px;
            text-align: center;
            color: #fff;
            background:
                linear-gradient(160deg, rgba(255,255,255,.10), transparent 45%),
                linear-gradient(200deg, #6f7a96, var(--slate-deep));
            overflow: hidden;
        }

        .lights {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 96px;
            pointer-events: none;
        }
        .lights .wire { fill: none; stroke: rgba(255,255,255,.55); stroke-width: 1.5; }
        .lights .cap  { fill: #1f2540; }
        .lights .bulb { fill: var(--bulb); filter: drop-shadow(0 0 6px rgba(245,185,74,.9)); animation: glow 3.2s ease-in-out infinite; }
        .lights .bulb:nth-of-type(2n) { animation-delay: .6s; }
        .lights .bulb:nth-of-type(3n) { animation-delay: 1.3s; }
        .lights .bulb:nth-of-type(5n) { animation-delay: 2s; }
        @keyframes glow { 0%,100% { opacity: 1; } 50% { opacity: .55; } }

        .logo {
            width: 58px; height: 58px;
            margin: 0 auto 12px;
            border-radius: 16px;
            background: rgba(255,255,255,.14);
            display: grid; place-items: center;
            overflow: hidden;
        }
        .logo img { width: 100%; height: 100%; object-fit: contain; display: block; }

        .head h1 {
            margin: 0;
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 36px;
            line-height: 1;
            letter-spacing: 3px;
            text-shadow: 0 2px 10px rgba(0,0,0,.25);
        }
        .divider {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin: 12px auto 10px;
            max-width: 280px;
            color: var(--bulb);
            font-size: 11px;
        }
        .divider::before, .divider::after {
            content: ""; flex: 1; height: 1px; background: rgba(255,255,255,.35);
        }
        .head .tag {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: .4px;
            color: #e8ebf3;
        }
        .head .tag span { color: var(--bulb); }

        /* ---------- Form (same design as before) ---------- */
        .panel { padding: 28px 36px 24px; }
        .panel h2 {
            margin: 0 0 4px;
            font-family: 'Fraunces', Georgia, serif;
            font-size: 24px;
            color: var(--slate-deep);
        }
        .panel .lead { margin: 0 0 22px; color: var(--slate-mid); }

        .field { margin-bottom: 16px; }
        .field label {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
            font-size: 13px;
            color: var(--slate-deep);
        }
        .control { position: relative; display: flex; align-items: center; }
        .control > i.lead-icon {
            position: absolute; left: 14px;
            color: var(--slate-edge); font-size: 14px; pointer-events: none;
        }
        .control input {
            width: 100%;
            height: 46px;
            padding: 0 44px 0 40px;
            font: inherit; font-size: 14px;
            color: var(--slate-deep);
            background: #fff;
            border: 1.5px solid #c9cedb;
            border-radius: 10px;
            transition: border-color .15s, box-shadow .15s;
        }
        .control input::placeholder { color: #9aa1b4; }
        .control input:hover { border-color: var(--slate); }
        .control input:focus {
            outline: none;
            border-color: var(--slate-deep);
            box-shadow: 0 0 0 4px rgba(156,164,183,.45);
        }
        .eye {
            position: absolute; right: 6px;
            width: 36px; height: 36px;
            display: grid; place-items: center;
            background: none; border: 0; border-radius: 8px;
            color: var(--slate-edge); cursor: pointer;
        }
        .eye:hover { color: var(--slate-deep); background: var(--mist); }
        .eye:focus-visible { outline: 2px solid var(--slate-deep); }

        .error { margin: 6px 0 0; color: var(--danger); font-size: 12.5px; font-weight: 600; }
        .field.has-error input { border-color: var(--danger); }

        .status {
            margin: 0 0 14px;
            padding: 10px 12px;
            color: #14532d;
            background: #e6f4e6;
            border: 1px solid #7fb87f;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
        .btn {
            height: 46px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 0 20px;
            font: inherit; font-size: 14px; font-weight: 700;
            border-radius: 10px; cursor: pointer;
            transition: transform .12s, background .15s;
        }
        .btn-primary {
            flex: 1; color: #fff;
            background: var(--slate-deep);
            border: 1px solid var(--slate-deep);
            box-shadow: 0 8px 16px -8px rgba(44,51,80,.8);
        }
        .btn-primary:hover { background: #3a4366; }
        .btn-ghost { color: var(--slate-deep); background: transparent; border: 1.5px solid #c9cedb; }
        .btn-ghost:hover { background: var(--mist); border-color: var(--slate); }
        .btn:active { transform: translateY(1px); }
        .btn:focus-visible { outline: 3px solid rgba(44,51,80,.45); outline-offset: 2px; }
        .btn:disabled { opacity: .7; cursor: wait; }

        .foot {
            margin-top: 24px; padding-top: 14px;
            border-top: 1px solid #e0e3ec;
            font-size: 12px; color: #7c849b; text-align: center;
        }

        @media (max-width: 480px) {
            .head h1 { font-size: 30px; letter-spacing: 2px; }
            .panel { padding: 24px 22px 20px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .lights .bulb { animation: none; }
            .btn, .control input { transition: none; }
        }
    </style>
</head>

<body>

    <main class="card" role="main">

        <!-- Name above the form -->
        <header class="head">
            <svg class="lights" viewBox="0 0 460 96" preserveAspectRatio="none" aria-hidden="true">
                <path class="wire" d="M0,10 Q58,52 115,22 T230,24 T345,20 T460,12" />
                <g>
                    <rect class="cap" x="50"  y="34" width="8" height="7" rx="2" /><circle class="bulb" cx="54"  cy="52" r="8" />
                    <rect class="cap" x="104" y="26" width="8" height="7" rx="2" /><circle class="bulb" cx="108" cy="44" r="8" />
                    <rect class="cap" x="164" y="28" width="8" height="7" rx="2" /><circle class="bulb" cx="168" cy="46" r="8" />
                    <rect class="cap" x="226" y="26" width="8" height="7" rx="2" /><circle class="bulb" cx="230" cy="44" r="8" />
                    <rect class="cap" x="286" y="27" width="8" height="7" rx="2" /><circle class="bulb" cx="290" cy="45" r="8" />
                    <rect class="cap" x="346" y="24" width="8" height="7" rx="2" /><circle class="bulb" cx="350" cy="42" r="8" />
                    <rect class="cap" x="404" y="20" width="8" height="7" rx="2" /><circle class="bulb" cx="408" cy="38" r="8" />
                </g>
            </svg>

            <div class="logo">
                <img src="{{ asset('assets/images/others/logo.png') }}" alt="Aftab Traders logo"
                     onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=&quot;fa-solid fa-lightbulb&quot; style=&quot;font-size:24px;color:#f5b94a&quot;></i>'">
            </div>

            <h3>AFTAB TRADERS</h3>
            <div class="divider"><i class="fa-solid fa-star"></i></div>
            <p class="tag"><span>Decorations</span> &amp; Made in China Lights</p>
        </header>

        <section class="panel">

            @if (session('status'))
                <p class="status">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf

                <div class="field @error('email') has-error @enderror">
                    <label for="email">User name or Email</label>
                    <div class="control">
                        <i class="fa-regular fa-user lead-icon"></i>
                        <input type="text" id="email" name="email" value="{{ old('email') }}"
                               placeholder="Username or email" required autofocus autocomplete="username">
                    </div>
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field @error('password') has-error @enderror">
                    <label for="password">Password</label>
                    <div class="control">
                        <i class="fa-solid fa-lock lead-icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Enter your password" required autocomplete="current-password">
                        <button type="button" class="eye" onclick="togglePassword()" title="Show / hide password" aria-label="Show or hide password">
                            <i id="togglePasswordIcon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <i class="fa-solid fa-right-to-bracket"></i> <span id="btnText">Login</span>
                    </button>
                </div>

                <div class="foot" style="margin-top:10px;text-align:center;">
                    <a href="{{ route('password.request') }}">Forgot your password?</a>
                </div>
            </form>

            <div class="foot">&copy; {{ date('Y') }} Aftab Traders. All rights reserved.</div>
        </section>
    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function exitPage() {
            document.getElementById('loginForm').reset();
            window.close();
            setTimeout(function () { window.location.replace('{{ url('/') }}'); }, 100);
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            document.getElementById('btnText').textContent = 'Please wait...';
            btn.disabled = true;
        });
    </script>

</body>

</html>