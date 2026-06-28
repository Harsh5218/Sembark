@extends('common.base')
@section('content')
    <style>
        /* Navbar */
        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-box {
            border: 2px solid var(--accent);
            color: var(--accent);
            font-weight: 700;
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
        }

        .nav-title {
            font-size: 16px;
            font-weight: 600;
        }

        .logout-btn {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .logout-btn:hover {
            border-color: var(--red);
            color: var(--red);
        }

        /* Page */
        .page {
            padding: 36px 32px;
            max-width: 720px;
            margin: 0 auto;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .page-heading p {
            font-size: 13.5px;
            color: var(--text-2);
            margin-top: 4px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-2);
            text-decoration: none;
            margin-bottom: 24px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--accent);
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            animation: fadeUp 0.4s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-bar {
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--blue));
        }

        .card-header {
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-icon {
            width: 36px;
            height: 36px;
            background: rgba(240, 165, 0, 0.12);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .card-header-text h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
        }

        .card-header-text p {
            font-size: 12.5px;
            color: var(--text-2);
            margin-top: 2px;
        }

        /* Card body */
        .card-body {
            padding: 28px;
        }

        .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 20px;
        }

        .field input::placeholder {
            color: var(--text-3);
            font-size: 13px;
        }

        .field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.10);
        }

        /* Actions */
        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-generate {
            background: linear-gradient(135deg, var(--blue), var(--blue-dark));
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            border: none;
            border-radius: 8px;
            padding: 12px 28px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-generate:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-generate:active {
            transform: translateY(0);
        }

        .btn-cancel {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-size: 13px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            border-color: var(--text-2);
            color: var(--text-1);
        }

        /* Result box (hidden by default) */
        .result-box {
            display: none;
            margin-top: 24px;
            background: rgba(52, 201, 126, 0.07);
            border: 1px solid rgba(52, 201, 126, 0.25);
            border-radius: 10px;
            padding: 16px 20px;
        }

        .result-box.show {
            display: block;
        }

        .result-label {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--green);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 8px;
        }

        .result-url {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 14px;
        }

        .result-url span {
            color: var(--blue);
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }

        .copy-btn {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            padding: 5px 12px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            white-space: nowrap;
            transition: all 0.2s;
        }

        .copy-btn:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        /* Info note */
        .info-note {
            margin-top: 20px;
            background: rgba(79, 142, 247, 0.07);
            border: 1px solid rgba(79, 142, 247, 0.18);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 12.5px;
            color: var(--blue);
            display: flex;
            align-items: flex-start;
            gap: 8px;
            line-height: 1.5;
        }
    </style>
    <div class="page">

        <div class="page-heading">
            <h1>Member Dashboard</h1>
            <p>Create and manage your company's short links.</p>
        </div>

        <a style="text-decoration: none" href="{{ route('member.admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

        <div class="card">
            <div class="card-bar"></div>

            <div class="card-header">
                <div class="card-header-icon">🔗</div>
                <div class="card-header-text">
                    <h2>Generate Short URL</h2>
                    <p>Paste a long URL to instantly create a short link.</p>
                </div>
            </div>
            @if ($errors->has('error'))
                <div class="alert-error">
                    {{ $errors->first('error') }}
                </div>
            @endif
            <form method="POST" action="{{ route('member.save.short.url') }}">
                @csrf
                <div class="card-body">
                    <div class="field">
                        @error('url')
                            <small style="color:#f05353;display:block;margin-top:6px;">
                                {{ $message }}
                            </small>
                        @enderror
                        <label for="longUrl">Long URL</label>
                        <input id="longUrl" type="url" name="url"
                            placeholder="e.g. https://sembark.com/travel-software/features/best-itinerary-builder" />
                    </div>

                    <div class="form-actions">
                        <button class="btn-generate" type="submit">⚡ Generate</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@stop
