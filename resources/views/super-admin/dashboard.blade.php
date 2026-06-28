@extends('common.base')
@section('content')
    <style>
        /* ── Navbar ── */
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
            display: flex;
            align-items: center;
            gap: 6px;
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

        /* ── Page ── */
        .page {
            padding: 32px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .page-header p {
            font-size: 13.5px;
            color: var(--text-2);
            margin-top: 4px;
        }

        /* ── Section Card ── */
        .section-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-1);
        }

        /* ── Buttons ── */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111;
            font-weight: 700;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-blue {
            background: var(--blue);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
            text-decoration: none
        }

        .btn-blue:hover {
            background: var(--blue-dark);
        }

        .btn-outline {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-size: 12px;
            font-weight: 500;
            border-radius: 6px;
            padding: 5px 12px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 11px 24px;
            text-align: left;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--text-3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: var(--surface2);
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: var(--surface2);
        }

        tbody td {
            padding: 14px 24px;
            font-size: 13.5px;
            color: var(--text-1);
            vertical-align: middle;
        }

        .td-sub {
            font-size: 12px;
            color: var(--text-3);
            margin-top: 2px;
        }

        .td-num {
            font-variant-numeric: tabular-nums;
            font-weight: 600;
        }

        .td-hits {
            color: var(--green);
        }

        /* ── Short URL cell ── */
        .url-short {
            color: var(--blue);
            font-size: 13px;
            font-family: 'Courier New', monospace;
        }

        .url-long {
            color: var(--text-2);
            font-size: 12.5px;
            font-family: 'Courier New', monospace;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ── Tag ── */
        .tag {
            display: inline-block;
            background: rgba(79, 142, 247, 0.12);
            color: var(--blue);
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 5px;
            padding: 3px 9px;
        }

        /* ── Table footer ── */
        .table-footer {
            padding: 14px 24px;
            display: flex;
            align-items: center;
            /* justify-content: space-between; */
            gap: 20px;
            border-top: 1px solid var(--border);
        }

        .table-footer span {
            font-size: 12.5px;
            color: var(--text-3);
        }

        /* ── Toolbar (filter + download) ── */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-select {
            background: var(--surface2);
            border: 1px solid var(--border);
            color: var(--text-1);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            padding: 7px 12px;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            padding-right: 28px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238b91a8' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            transition: border-color 0.2s;
        }

        .filter-select:focus {
            border-color: var(--accent);
        }

        /* ── Stats strip ── */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border-bottom: 1px solid var(--border);
        }

        .stat-box {
            background: var(--surface);
            padding: 18px 24px;
        }

        .stat-label {
            font-size: 11.5px;
            color: var(--text-3);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .stat-value.gold {
            color: var(--accent);
        }

        .stat-value.blue {
            color: var(--blue);
        }

        .stat-value.green {
            color: var(--green);
        }
    </style>
    <div class="page">

        <div class="page-header">
            <h1>Super Admin Dashboard</h1>
            <p>Manage all clients and monitor short URL activity across the platform.</p>
        </div>
        <!-- Clients Table -->
        <div class="section-card">
            <div class="section-header">
                <span class="section-title">Clients</span>
                <a href="{{ route('create.client') }}" class="btn-blue">+ Invite</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Client Name</th>
                        <th>Users</th>
                        <th>Total Generated URLs</th>
                        <th>Total URL Hits</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listing['data'] as $key => $result)
                        <tr>
                            <td>
                                <div style="font-weight:600;">{{ ++$key }}</div>
                            </td>
                            <td>
                                <div style="color: white" class="td-sub">{{ $result['fname'] . ' ' . $result['lname'] }}
                                </div>
                            </td>
                            <td>
                                <div style="color: white" class="td-sub">{{ $result['users_count'] }}
                                </div>
                            </td>
                            <td>
                                <div style="color: white" class="td-sub">{{ $result['super_admin_short_urls_count'] }}
                                </div>
                            </td>
                            <td>
                                <div style="color: white" class="td-sub">{{ $result['super_admin_short_urls_sum_clicks'] ?? 0 }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td style="text-align: center" colspan="4" class="text-center py-4">
                                No records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="table-footer">
                @isset($listing)
                    <span>Showing {{ $listing['to'] }} of total {{ $listing['total'] }}</span>
                    <a style="text-decoration: none" href="{{ route('client.listing') }}" class="btn-outline">View All</a>
                @endisset
            </div>
        </div>

        <!-- Generated Short URLs -->
        <div class="section-card">
            <div class="section-header">
                <span class="section-title">Generated Short URLs</span>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Short URL</th>
                        <th>Hits</th>
                        <th>Client</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($short_url['data'] as $key => $result)
                        <tr>
                            <td><span class="url-short">{{ $result['short_code'] }}</span></td>
                            <td><span class="td-hits-zero">{{$result['clicks']}}</span></td>
                            <td><span class="tag">{{ $result['user']['fname'] ?? '' }}</span></td>
                            <td class="td-date">{{ $result['created_at'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td style="text-align: center" colspan="4" class="text-center py-4">
                                No records found.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
            <div class="table-footer">
                @isset($short_url)
                    <span>Showing {{ $short_url['to'] }} of total {{ $short_url['total'] }}</span>
                    <a style="text-decoration: none" href="{{ route('short.url-listing') }}" class="btn-outline">View All</a>
                @endisset
            </div>
        </div>

    </div>

    <!-- Invite Modal -->
    <div id="inviteModal"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px); z-index:200; align-items:center; justify-content:center;">
        <div
            style="background:#181c27; border:1px solid #2a2f42; border-radius:14px; padding:32px; width:420px; position:relative;">
            <div
                style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f0a500,#4f8ef7);border-radius:14px 14px 0 0;">
            </div>
            <h2 style="font-size:17px;font-weight:700;margin-bottom:6px;">Invite New Client</h2>
            <p style="font-size:13px;color:#8b91a8;margin-bottom:24px;">Send an invitation to onboard a new client
                company.</p>
            <label
                style="font-size:12px;font-weight:600;color:#8b91a8;text-transform:uppercase;letter-spacing:0.4px;display:block;margin-bottom:6px;">Client
                Name</label>
            <input type="text" placeholder="Client Name..."
                style="width:100%;background:#12151e;border:1.5px solid #2a2f42;border-radius:8px;padding:10px 14px;color:#f0f2f8;font-size:14px;font-family:'Inter',sans-serif;outline:none;margin-bottom:16px;">
            <label
                style="font-size:12px;font-weight:600;color:#8b91a8;text-transform:uppercase;letter-spacing:0.4px;display:block;margin-bottom:6px;">Email
                Address</label>
            <input type="email" placeholder="e.g. sample@example.com"
                style="width:100%;background:#12151e;border:1.5px solid #2a2f42;border-radius:8px;padding:10px 14px;color:#f0f2f8;font-size:14px;font-family:'Inter',sans-serif;outline:none;margin-bottom:24px;">
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button onclick="document.getElementById('inviteModal').style.display='none'"
                    style="background:none;border:1px solid #2a2f42;color:#8b91a8;padding:9px 18px;border-radius:8px;cursor:pointer;font-family:'Inter',sans-serif;font-size:13px;">Cancel</button>
                <button
                    style="background:linear-gradient(135deg,#f0a500,#e07b00);color:#111;font-weight:700;font-size:13px;border:none;border-radius:8px;padding:9px 20px;cursor:pointer;font-family:'Inter',sans-serif;">Send
                    Invitation</button>
            </div>
        </div>
    </div>
@stop
