<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/others/logo.png') }}">
    <title>Create Account | Aftab Traders</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { box-sizing: border-box; }

        html, body { min-height: 100%; margin: 0; }

        body {
            font-family: Tahoma, Verdana, 'Segoe UI', sans-serif;
            font-size: 12px;
            color: #111;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background:
                radial-gradient(circle at 15% 20%, rgba(255,255,255,.55), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(255,255,255,.35), transparent 40%),
                linear-gradient(135deg, #9fd3e6, #4aa3c7 55%, #2b7ea3);
        }

        .win {
            width: 100%;
            max-width: 460px;
            background: #ece9d8;
            border: 1px solid #5b7fa3;
            border-radius: 6px 6px 3px 3px;
            box-shadow: 0 10px 30px rgba(0,0,0,.35);
            overflow: hidden;
        }

        .win-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            background: linear-gradient(#3d95e8, #0b5ed7 45%, #0a4fc0);
            text-shadow: 1px 1px 0 rgba(0,0,0,.4);
        }
        .win-bar i { font-size: 11px; }

        .win-body { padding: 18px 22px 12px; }

        .title {
            margin: 4px 0 14px;
            text-align: center;
            font-family: 'Times New Roman', Georgia, serif;
            font-size: 26px;
            font-weight: 700;
            color: #1a2b6d;
            text-decoration: underline;
            text-underline-offset: 4px;
            letter-spacing: .3px;
        }

        .box {
            background: #f6f6f2;
            border: 2px groove #fff;
            outline: 1px solid #a8a6a0;
            padding: 12px 18px 14px;
        }

        .subtitle {
            margin: 0 0 12px;
            text-align: center;
            font-weight: 700;
            text-decoration: underline;
        }

        .row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }
        .row label {
            width: 96px;
            flex: none;
            font-weight: 700;
            text-align: right;
        }
        .row input[type="text"],
        .row input[type="email"],
        .row input[type="password"] {
            flex: 1;
            min-width: 0;
            height: 24px;
            padding: 2px 6px;
            font: inherit;
            background: #fff;
            border: 1px solid #7f9db9;
            border-top-color: #5d7a96;
            box-shadow: inset 1px 1px 2px rgba(0,0,0,.18);
        }
        .row input:focus { outline: 2px solid #3d95e8; outline-offset: 0; }

        .error {
            margin: -2px 0 8px 106px;
            color: #b00020;
            font-size: 11px;
        }

        .eye {
            cursor: pointer;
            color: #444;
            width: 22px;
            text-align: center;
        }

        .agree {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 10px 0 0 106px;
            font-size: 11px;
        }
        .agree a { color: #0645ad; text-decoration: underline; }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 74px;
            height: 26px;
            padding: 0 12px;
            font: inherit;
            font-weight: 700;
            color: #111;
            text-decoration: none;
            cursor: pointer;
            background: linear-gradient(#fff, #e3e1d3);
            border: 1px solid #003c74;
            border-radius: 3px;
        }
        .btn:hover { background: linear-gradient(#fff, #f2e3b0); border-color: #e5a800; }
        .btn:active { background: #d6d3c3; }
        .btn:focus-visible { outline: 2px dotted #000; outline-offset: 2px; }
        .btn:disabled { opacity: .7; cursor: wait; }
        .btn .fa-user-plus { color: #2a8a2a; }
        .btn .fa-circle-xmark { color: #c62828; }

        .foot {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 2px 0;
            font-size: 10px;
        }
        .foot a { color: #0645ad; text-decoration: underline; }
        .foot a:hover { color: #c62828; }

        @media (max-width: 480px) {
            body { padding: 10px; }
            .win-body { padding: 14px 12px 10px; }
            .title { font-size: 22px; }
            .box { padding: 12px; }
            .row { flex-wrap: wrap; gap: 4px 6px; }
            .row label {
                flex: 0 0 100%;
                width: 100%;
                text-align: left;
            }
            .row input[type="text"],
            .row input[type="email"],
            .row input[type="password"] {
                height: 30px;
            }
            .error { margin: -2px 0 8px 0; }
            .agree { margin: 10px 0 0 0; }
            .actions { flex-wrap: wrap; }
            .actions .btn { flex: 1 1 auto; height: 30px; }
            .foot {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 4px;
            }
        }
    </style>
</head>

<body>

    <main class="win" role="main">
        <div class="win-bar">
            <i class="fas fa-user-plus"></i> Aftab Traders
        </div>

        <div class="win-body">
            <h1 class="title">Create Account</h1>

            <form method="POST" action="{{ route('register') }}" id="registerForm" class="box">
                @csrf

                <p class="subtitle">Please provide your details</p>

                <div class="row">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </div>
                @error('name')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="row">
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                </div>
                @error('email')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="row">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                    <i class="fa-solid fa-eye eye" onclick="togglePassword('password', this)" title="Show / hide password"></i>
                </div>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror

                <div class="row">
                    <label for="password_confirmation">Confirm:</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    <i class="fa-solid fa-eye eye" onclick="togglePassword('password_confirmation', this)" title="Show / hide password"></i>
                </div>
                @error('password_confirmation')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label class="agree">
                    <input type="checkbox" name="remember">
                    <span>I agree to the <a href="#">Privacy Policy</a></span>
                </label>

                <div class="actions">
                    <button type="submit" id="submitBtn" class="btn">
                        <i class="fa-solid fa-user-plus"></i> <span id="btnText">Register</span>
                    </button>
                    <button type="button" class="btn" onclick="exitPage()">
                        <i class="fa-solid fa-circle-xmark"></i> Exit
                    </button>
                </div>

                <div class="foot">
                    <span>Already have an account? <a href="{{ route('login') }}">Sign in</a></span>
                    <a href="{{ url('/') }}">Back to website</a>
                </div>
            </form>
        </div>
    </main>

    <script>
        function togglePassword(fieldId, icon) {
            const input = document.getElementById(fieldId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function exitPage() {
            document.getElementById('registerForm').reset();
            window.close();
            // Tab closes if the browser allows it (tab opened by script, or single history entry).
            // Otherwise the login/register URL is replaced by the site home, so it leaves the address bar and history.
            setTimeout(function () { window.location.replace('{{ url('/') }}'); }, 100);
        }

        document.getElementById('registerForm').addEventListener('submit', function () {
            document.getElementById('btnText').textContent = 'Please wait...';
            document.getElementById('submitBtn').disabled = true;
        });
    </script>

</body>

</html>