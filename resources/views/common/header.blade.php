<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Client Admin Dashboard — Sembark</title>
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
            --surface2: #1e2235;
            --border: #2a2f42;
            --accent: #f0a500;
            --accent2: #e07b00;
            --blue: #4f8ef7;
            --blue-dark: #3a72d8;
            --text-1: #f0f2f8;
            --text-2: #8b91a8;
            --text-3: #555b72;
            --green: #34c97e;
            --red: #f05353;
            --purple: #a78bfa;
            --input-bg: #12151e;
        }

        body {
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            color: var(--text-1);
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo-box">&gt;URL&lt;</span>
            <span class="nav-title">Dashboard</span>
        </div>
        <a style="text-decoration: none" href="{{ route('user.logout') }}" class="logout-btn">Logout →</a>
    </nav>
