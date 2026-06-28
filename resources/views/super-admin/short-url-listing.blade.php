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
            max-width: 1000px;
            margin: 0 auto;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: visible;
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
            border-radius: 14px 14px 0 0;
        }

        /* Card header */
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .card-header h2 {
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

        /* Filter dropdown */
        .filter-wrap {
            position: relative;
        }

        .filter-btn {
            background: var(--surface2);
            border: 1.5px solid var(--border);
            color: var(--text-1);
            font-size: 13px;
            font-family: 'Inter', sans-serif;
            border-radius: 8px;
            padding: 8px 36px 8px 14px;
            cursor: pointer;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238b91a8' stroke-width='2.5'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            transition: border-color 0.2s;
            min-width: 130px;
        }

        .filter-btn:focus,
        .filter-btn:hover {
            border-color: var(--accent);
        }

        /* Dropdown menu */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            min-width: 150px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            z-index: 200;
        }

        .dropdown-menu.open {
            display: block;
        }

        .dropdown-item {
            padding: 10px 16px;
            font-size: 13.5px;
            color: var(--text-2);
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }

        .dropdown-item:hover {
            background: rgba(240, 165, 0, 0.08);
            color: var(--accent);
        }

        .dropdown-item.active {
            color: var(--accent);
            font-weight: 600;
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
        .table-wrap {
            overflow: hidden;
            border-radius: 0 0 14px 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 11px 20px;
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
            padding: 15px 20px;
            font-size: 13.5px;
            color: var(--text-1);
            vertical-align: middle;
        }

        .url-short {
            color: var(--blue);
            font-family: 'Courier New', monospace;
            font-size: 13px;
        }

        .url-long {
            color: var(--text-2);
            font-family: 'Courier New', monospace;
            font-size: 12.5px;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .td-hits-zero {
            color: var(--text-3);
            font-weight: 600;
        }

        .td-hits {
            color: var(--green);
            font-weight: 600;
        }

        .tag {
            display: inline-block;
            background: rgba(79, 142, 247, 0.12);
            color: var(--blue);
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 5px;
            padding: 3px 9px;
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
            font-size: 12.5px;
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

        /* hint label */
        .filter-hint {
            font-size: 11px;
            color: var(--text-3);
            position: absolute;
            top: -18px;
            right: 0;
            white-space: nowrap;
        }
    </style>

    <div class="page">
        <div class="card">
            <div class="card-bar"></div>

            <div class="card-header">
                <h2>Generated Short URLs</h2>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Short URL</th>
                            <th>Hits</th>
                            <th>Client</th>
                            <th>Created On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($short_url['data'] as $key => $result)
                            <tr>
                                <td><span
                                        class="url-short">{{ ($short_url['current_page'] - 1) * $short_url['per_page'] + $loop->iteration }}</span>
                                </td>
                                <td><span class="url-short">{{ $result['short_code'] }}</span></td>
                                <td><span class="td-hits-zero">{{ $result['clicks'] }}</span></td>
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
            </div>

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
