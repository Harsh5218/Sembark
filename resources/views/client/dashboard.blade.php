@extends('common.base')
@section('content')
<style>
    /* ── Page Heading ── */
    .page-heading {
            margin-bottom: 4px;
        }

        .page-heading h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: var(--text-1);
        }

        .page-heading p {
            font-size: 13.5px;
            color: var(--text-2);
            margin-top: 4px;
        }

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
            max-width: 1050px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        /* ── Section Card ── */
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

        /* ── Card Header ── */
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            position: relative;
        }

        .card-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--accent);
        }

        /* ── Buttons ── */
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
        }

        .btn-blue:hover {
            background: var(--blue-dark);
        }

        .btn-amber {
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

        .btn-amber:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-outline {
            background: none;
            border: 1px solid var(--blue);
            color: var(--blue);
            font-size: 12px;
            font-weight: 600;
            border-radius: 6px;
            padding: 5px 14px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background: var(--blue);
            color: #fff;
        }

        /* ── Toolbar ── */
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

        .filter-select:focus,
        .filter-select:hover {
            border-color: var(--accent);
        }

        /* ── Table ── */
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
            padding: 14px 20px;
            font-size: 13.5px;
            color: var(--text-1);
            vertical-align: middle;
        }

        /* URL cells */
        .url-short {
            color: var(--blue);
            font-family: 'Courier New', monospace;
            font-size: 12.5px;
        }

        .url-long {
            color: var(--text-2);
            font-family: 'Courier New', monospace;
            font-size: 12px;
            max-width: 180px;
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

        .td-date {
            color: var(--text-2);
            font-size: 12.5px;
            white-space: nowrap;
        }

        /* Member name */
        .member-name {
            font-weight: 600;
        }

        .td-email {
            color: var(--text-2);
            font-size: 12.5px;
        }

        /* Role badge */
        .badge {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 5px;
            padding: 3px 9px;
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

        .td-hits-green {
            color: var(--green);
            font-weight: 600;
        }

        /* ── Table Footer ── */
        .table-footer {
            padding: 13px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid var(--border);
        }

        .table-footer span {
            font-size: 12px;
            color: var(--text-3);
        }

        /* ── Generate Modal ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px);
            z-index: 300;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
            width: 480px;
            position: relative;
        }

        .modal-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--blue));
            border-radius: 14px 14px 0 0;
        }

        .modal h2 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .modal p {
            font-size: 13px;
            color: var(--text-2);
            margin-bottom: 22px;
        }

        .modal label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 7px;
        }

        .modal input {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            outline: none;
            margin-bottom: 22px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .modal input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.10);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-cancel-modal {
            background: none;
            border: 1px solid var(--border);
            color: var(--text-2);
            font-size: 13px;
            font-weight: 500;
            border-radius: 8px;
            padding: 9px 18px;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }

        .btn-cancel-modal:hover {
            border-color: var(--text-2);
            color: var(--text-1);
        }

        /* ── Invite Modal ── */
        .invite-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 8px;
        }

        .invite-grid .field {
            margin-bottom: 16px;
        }

        .invite-grid .field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-2);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 7px;
        }

        .invite-grid .field input,
        .invite-grid .field select {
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
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .invite-grid .field input:focus,
        .invite-grid .field select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(240, 165, 0, 0.10);
        }
</style>
    <div class="page">
        <div class="page-heading">
            <h1>Admin Dashboard</h1>
            <p>Manage your company's short URLs and team members.</p>
        </div>

        <!-- ── Generated Short URLs ── -->
        <div class="card">
            <div class="card-bar"></div>
            <div class="card-header">
                <div class="card-header-left">
                    <span class="section-title">Generated Short URLs</span>
                    <a style="text-decoration: none" href="{{ route('short.url') }}" class="btn-blue">+
                        Generate</a>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Short URL</th>
                        <th>Hits</th>
                        <th>User</th>
                        <th>Created On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($short_url['data'] as $key => $url)
                        <tr>
                        <tr>
                            <td><span class="url-short">{{ ++$key }}</span></td> 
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
                    <a style="text-decoration: none" href="{{ route('short.url.listing.page') }}" class="btn-outline">View
                        All</a>
                @endisset
            </div>
        </div>

        <!-- ── Team Members ── -->
        <div class="card">
            <div class="card-bar"></div>
            <div class="card-header">
                <span class="section-title">Team Members</span>
                <a style="text-decoration:none" href="{{ route('create.user') }}" class="btn-blue">+ Invite</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Id</th>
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
                            <td><span class="badge badge-admin">
                                    @if ($result['role_id'] == 2)
                                        Admin
                                    @else
                                        Member
                                    @endif
                                </span></td>
                            <td><span class="td-num">{{ $result['short_urls_count'] }}</span></td>
                            <td><span class="td-num td-hits-green">{{$result['short_urls_count']}}</span></td>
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
                    <a style="text-decoration: none" href="{{ route('member.listing') }}" class="btn-outline">View All</a>
                @endisset
            </div>
        </div>

    </div>

    <!-- ── Generate Short URL Modal ── -->
    <div class="modal-overlay" id="generateModal">
        <div class="modal">
            <div class="modal-bar"></div>
            <h2>Generate Short URL</h2>
            <p>Paste a long URL below to create a short link.</p>
            <label for="longUrl">Long URL</label>
            <input id="longUrl" type="url" placeholder="e.g. https://example.com/very/long/path" />
            <div class="modal-actions">
                <button class="btn-cancel-modal"
                    onclick="document.getElementById('generateModal').classList.remove('open')">Cancel</button>
                <button class="btn-amber" style="padding:9px 22px;">Generate</button>
            </div>
        </div>
    </div>

    <!-- ── Invite Team Member Modal ── -->
    <div class="modal-overlay" id="inviteModal">
        <div class="modal">
            <div class="modal-bar"></div>
            <h2>Invite New Team Member</h2>
            <p>Send an invitation to add a member to your company.</p>
            <div class="invite-grid">
                <div class="field">
                    <label>Name</label>
                    <input type="text" placeholder="User Name" />
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" placeholder="ex. sample@example.com" />
                </div>
                <div class="field">
                    <label>Role</label>
                    <select>
                        <option>Member</option>
                        <option>Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-actions" style="margin-top:8px;">
                <button class="btn-cancel-modal"
                    onclick="document.getElementById('inviteModal').classList.remove('open')">Cancel</button>
                <button class="btn-amber" style="padding:9px 22px;">Send Invitation</button>
            </div>
        </div>
    </div>
@stop
