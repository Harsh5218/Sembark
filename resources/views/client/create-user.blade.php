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
            max-width: 860px;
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
            font-size: 16px;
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

        /* Form 3-col grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 28px;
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

        .field input,
        .field select {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field input::placeholder {
            color: var(--text-3);
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.10);
        }

        /* Select arrow */
        .select-wrap {
            position: relative;
        }

        .select-wrap select {
            padding-right: 36px;
            cursor: pointer;
        }

        .select-wrap::after {
            content: '';
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 5px solid var(--text-2);
            pointer-events: none;
        }

        /* Actions */
        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-send {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111;
            font-weight: 700;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            border: none;
            border-radius: 8px;
            padding: 11px 26px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-send:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-size: 13px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            padding: 11px 20px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            border-color: var(--text-2);
            color: var(--text-1);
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

        .info-note span {
            flex-shrink: 0;
            margin-top: 1px;
        }
    </style>

    <div class="page">

        <div class="page-heading">
            <h1>Client Admin Dashboard</h1>
            <p>Manage your company's short URLs and team members.</p>
        </div>

        <a href="{{ route('client.admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

        <div class="card">
            <div class="card-bar"></div>

            <div class="card-header">
                <div class="card-header-icon">👥</div>
                <div class="card-header-text">
                    <h2>Invite New Team Member</h2>
                    <p>Send an invitation to add a new member to your company.</p>
                </div>
            </div>
            @if ($errors->has('error'))
                <div class="alert-error">
                    {{ $errors->first('error') }}
                </div>
            @endif
            <form method="POST" action="{{ route('save.client') }}">
                @csrf
                <div class="card-body">
                    <div class="form-grid">
                        <div class="field">
                            @error('name')
                                <small style="color:#f05353;display:block;margin-top:6px;">
                                    {{ $message }}
                                </small>
                            @enderror
                            <label for="userName">Name</label>
                            <input id="userName" name="name" value="{{ old('name') }}" type="text" placeholder="User Name" />
                        </div>
                        <div class="field">
                            @error('email')
                                <small style="color:#f05353;display:block;margin-top:6px;">
                                    {{ $message }}
                                </small>
                            @enderror
                            <label for="userEmail">Email</label>
                            <input id="userEmail" type="email" value="{{ old('email') }}" name="email" placeholder="ex. sample@example.com" />
                        </div>
                        <div class="field">
                            @error('role')
                                <small style="color:#f05353;display:block;margin-top:6px;">
                                    {{ $message }}
                                </small>
                            @enderror
                            <label for="userRole">Role</label>
                            <div class="select-wrap">
                                <select id="userRole" name="role">
                                    <option value="3">Member</option>
                                    <option value="2">Admin</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button class="btn-send">✉ Send Invitation</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@stop
