<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sembark URL Shortner — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #0f1117;
            --surface: #181c27;
            --border: #2a2f42;
            --accent: #f0a500;
            --accent2: #e07b00;
            --blue: #4f8ef7;
            --blue-dark: #3a72d8;
            --text-1: #f0f2f8;
            --text-2: #8b91a8;
            --text-3: #555b72;
            --input-bg: #12151e;
            --error: #f05353;
        }

        body {
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            position: relative;
            overflow: hidden;
        }

        /* Ambient glow blobs */
        body::before {
            content: '';
            position: fixed;
            top: -120px;
            left: -120px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(240, 165, 0, 0.10) 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            right: -100px;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(79, 142, 247, 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .wrapper {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--accent);
            color: var(--accent);
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.5px;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: 'Inter', monospace;
            line-height: 1;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 600;
            color: var(--text-1);
            letter-spacing: -0.2px;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 36px 36px 32px;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--blue));
            border-radius: 14px 14px 0 0;
        }

        .card-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.4px;
            margin-bottom: 6px;
        }

        .card-sub {
            font-size: 13.5px;
            color: var(--text-2);
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Fields */
        .field {
            margin-bottom: 20px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-2);
            margin-bottom: 7px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .field input {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input::placeholder {
            color: var(--text-3);
        }

        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.10);
        }

        .field-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 7px;
        }

        .field-row label {
            margin-bottom: 0;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-2);
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .forgot {
            font-size: 12px;
            color: var(--blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s;
        }

        .forgot:hover {
            color: var(--accent);
        }

        /* Button */
        .btn {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111;
            font-size: 14.5px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            letter-spacing: 0.2px;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }

        .divider span {
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider p {
            font-size: 12px;
            color: var(--text-3);
        }

        /* Footer */
        .card-footer {
            text-align: center;
            font-size: 13px;
            color: var(--text-2);
        }

        .card-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .card-footer a:hover {
            text-decoration: underline;
        }

        .bottom-note {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: var(--text-3);
        }

        .error-input {
            border-color: #f05353 !important;
            box-shadow: 0 0 0 3px rgba(240, 83, 83, .15);
        }

        .alert-error {
            background: rgba(240, 83, 83, 0.1);
            border: 1px solid #f05353;
            color: #f05353;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="wrapper">

        <div class="card">
            <h1 class="card-title">Welcome back</h1>
            <p class="card-sub">Sign in to manage your short links.</p>
            @if ($errors->has('error'))
                <div class="alert-error">
                    {{ $errors->first('error') }}
                </div>
            @endif
            <form method="POST" action="{{ route('user.login') }}">
                @csrf
                <div class="field">
                    @error('email')
                        <small style="color:#f05353;display:block;margin-top:6px;">
                            {{ $message }}
                        </small>
                    @enderror

                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="@error('email') error-input @enderror">
                </div>
                @error('password')
                    <small style="color:#f05353;display:block;margin-top:6px;">
                        {{ $message }}
                    </small>
                @enderror

                <div class="field">
                    <div class="field-row">
                        <label for="password">Password</label>
                    </div>
                    <input id="password" type="password" name="password"
                        class="@error('password') error-input @enderror">
                </div>
                <button class="btn">Login</button>
            </form>
        </div>
    </div>
</body>

</html>
