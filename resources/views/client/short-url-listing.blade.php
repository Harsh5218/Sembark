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
            max-width: 1050px;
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

        /* Card Header */
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--accent);
        }

        /* Toolbar */
        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .filter-hint {
            font-size: 11px;
            color: var(--text-3);
            position: absolute;
            top: -20px;
            right: 0;
            white-space: nowrap;
        }

        .filter-select {
            background: var(--surface2);
            border: 1.5px solid var(--border);
            color: var(--text-1);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            padding: 8px 32px 8px 13px;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='11' height='11' viewBox='0 0 24 24' fill='none' stroke='%238b91a8' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            transition: border-color 0.2s;
            min-width: 130px;
        }

        .filter-select:hover,
        .filter-select:focus {
            border-color: var(--accent);
        }

        .btn-download {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #111;
            font-weight: 700;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 9px 20px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s, transform 0.15s;
            white-space: nowrap;
        }

        .btn-download:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 11px 20px;
            text-align: left;
            font-size: 11px;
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
            background: rgba(30, 34, 53, 0.7);
        }

        tbody td {
            padding: 15px 20px;
            font-size: 13.5px;
            color: var(--text-1);
            vertical-align: middle;
        }

        .url-short {
            color: var(--blue);
            font-family: 'Courier New', monospace;
            font-size: 12.5px;
        }

        .url-long {
            color: var(--text-2);
            font-family: 'Courier New', monospace;
            font-size: 12px;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hits-zero {
            color: var(--text-3);
            font-weight: 600;
        }

        .hits-val {
            color: var(--green);
            font-weight: 600;
        }

        .td-user {
            color: var(--text-2);
            font-size: 13px;
        }

        .td-date {
            color: var(--text-2);
            font-size: 12.5px;
            white-space: nowrap;
        }

        /* Table footer */
        .table-footer {
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--border);
        }

        .table-footer span {
            font-size: 12px;
            color: var(--text-3);
        }

        .pagination {
            display: flex;
            gap: 8px;
        }

        .btn-page {
            background: var(--blue);
            color: #fff;
            font-size: 12.5px;
            font-weight: 600;
            border: none;
            border-radius: 7px;
            padding: 7px 14px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
        }

        .btn-page:hover {
            background: var(--blue-dark);
        }

        .btn-page:disabled {
            background: var(--surface2);
            color: var(--text-3);
            border: 1px solid var(--border);
            cursor: not-allowed;
        }
    </style>

    <div class="page">

        <div class="page-heading">
            <h1>Client Admin Dashboard</h1>
            <p>View and manage all short URLs created within your company.</p>
        </div>

        <a href="{{ route('client.admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

        <div class="card">
            <div class="card-bar"></div>

            <div class="card-header">
                <span class="section-title">Generated Short URLs</span>
                <div class="toolbar">
                    <select class="filter-select">
                        <option>This Month</option>
                        <option>Last Month</option>
                        <option>Last Week</option>
                        <option>Today</option>
                    </select>
                    <button class="btn-download">↓ Download</button>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Short URL</th>
                        <th>Long URL</th>
                        <th>Hits</th>
                        <th>User</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($short_url['data'] as $url)
                        <tr>
                        <tr>
                            <td><span class="url-short">{{ ($short_url['current_page'] - 1) * $short_url['per_page'] + $loop->iteration }}</span></td>
                            <td><span class="url-short"><a href="{{ route('get.hit.url', ['id' => $url['id']]) }}"
                                target="_blank">{{ $url['short_code'] }}</a></span></td>
                            <td><span class="hits-zero">{{ $url['clicks'] }}</span></td>
                            <td style="color:var(--text-2); font-size:13px;">{{ $url['user']['fname'] ?? 'N/A' }}</td>
                            <td class="td-date">{{ $url['created_at'] }}</td>
                        </tr>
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
                    <div class="pagination">
                        <button class="btn-page" @if (empty($short_url['prev_page_url'])) disabled @endif
                            onclick="location.href='{{ $short_url['prev_page_url'] }}'">←
                            Prev</button>
                        <button class="btn-page" @if (empty($short_url['next_page_url'])) disabled @endif
                            onclick="location.href='{{ $short_url['next_page_url'] }}'">
                            Next →
                        </button>
                    </div>
                @endisset
            </div>
        </div>
    </div>
@stop
