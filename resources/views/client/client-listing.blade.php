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
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--accent);
        }

        .btn-blue {
            background: var(--blue);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background 0.2s;
        }

        .btn-blue:hover {
            background: var(--blue-dark);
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
            padding: 16px 20px;
            font-size: 13.5px;
            color: var(--text-1);
            vertical-align: middle;
        }

        .member-name {
            font-weight: 600;
        }

        .td-email {
            color: var(--text-2);
            font-size: 12.5px;
        }

        .badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 5px;
            padding: 3px 10px;
        }

        .badge-admin {
            background: rgba(240, 165, 0, 0.12);
            color: var(--accent);
        }

        .badge-member {
            background: rgba(167, 139, 250, 0.12);
            color: var(--purple);
        }

        .td-num {
            font-variant-numeric: tabular-nums;
            font-weight: 600;
        }

        .td-hits {
            color: var(--green);
            font-weight: 600;
        }

        /* Footer */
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

        /* Avatar */
        .member-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .av1 {
            background: rgba(240, 165, 0, 0.15);
            color: var(--accent);
        }

        .av2 {
            background: rgba(167, 139, 250, 0.15);
            color: var(--purple);
        }
    </style>

    <div class="page">

        <div class="page-heading">
            <h1>Client Admin Dashboard</h1>
            <p>View and manage your company's team members.</p>
        </div>

        <a href="{{ route('client.admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

        <div class="card">
            <div class="card-bar"></div>

            <div class="card-header">
                <span class="section-title">Team Members</span>
                <a style="text-decoration: none" href="{{ route('create.user') }}" class="btn-blue">+ Invite</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Total Generated URLs</th>
                        <th>Total URL Hits</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listing['data'] as $key => $result)
                        <tr>
                            <td><span class="member-name">{{ ++$key }}</span></td>
                            <td><span class="member-name">{{ $result['fname'] }}</span></td>
                            <td><span class="td-email">{{ $result['email'] }}</span></td>
                            <td>
                                @if ($result['role_id'] == 2)
                                    <span class="badge badge-admin">
                                        Admin
                                    </span>
                                @else
                                    <span class="badge badge-member">
                                        Member
                                    </span>
                                @endif
                            </td>
                            <td><span class="td-num">{{ $result['short_urls_count'] }}</span></td>
                            <td><span class="td-num td-hits-green">5200</span></td>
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
                    <div class="pagination">
                        <button class="btn-page" @if (empty($listing['prev_page_url'])) disabled @endif
                            onclick="location.href='{{ $listing['prev_page_url'] }}'">←
                            Prev</button>
                        <button class="btn-page" @if (empty($listing['next_page_url'])) disabled @endif
                            onclick="location.href='{{ $listing['next_page_url'] }}'">
                            Next →
                        </button>
                    </div>
                @endisset
            </div>
        </div>

    </div>
@stop
