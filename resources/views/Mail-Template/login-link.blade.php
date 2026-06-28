<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Sembark Account Details</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      background-color: #0f1117;
      font-family: 'Segoe UI', Arial, sans-serif;
      color: #f0f2f8;
      padding: 40px 16px;
      -webkit-font-smoothing: antialiased;
    }
    .wrapper {
      max-width: 580px;
      margin: 0 auto;
    }

    /* Brand */
    .brand {
      text-align: center;
      margin-bottom: 28px;
    }
    .brand-logo {
      display: inline-block;
      border: 2px solid #f0a500;
      color: #f0a500;
      font-weight: 700;
      font-size: 13px;
      padding: 5px 10px;
      border-radius: 5px;
      letter-spacing: 0.5px;
      margin-bottom: 10px;
    }
    .brand-name {
      display: block;
      font-size: 18px;
      font-weight: 700;
      color: #f0f2f8;
      letter-spacing: -0.2px;
    }

    /* Card */
    .card {
      background: #181c27;
      border: 1px solid #2a2f42;
      border-radius: 14px;
      overflow: hidden;
    }
    .card-top-bar {
      height: 4px;
      background: linear-gradient(90deg, #f0a500, #4f8ef7);
    }
    .card-body {
      padding: 36px 40px;
    }

    /* Greeting */
    .greeting {
      font-size: 22px;
      font-weight: 700;
      color: #f0f2f8;
      margin-bottom: 8px;
      letter-spacing: -0.3px;
    }
    .greeting span { color: #f0a500; }

    .intro {
      font-size: 14.5px;
      color: #8b91a8;
      line-height: 1.65;
      margin-bottom: 28px;
    }

    /* Credentials box */
    .credentials {
      background: #12151e;
      border: 1px solid #2a2f42;
      border-radius: 10px;
      padding: 24px 26px;
      margin-bottom: 28px;
    }
    .credentials-title {
      font-size: 11px;
      font-weight: 700;
      color: #555b72;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-bottom: 18px;
    }
    .cred-row {
      display: flex;
      align-items: center;
      margin-bottom: 14px;
    }
    .cred-row:last-child { margin-bottom: 0; }
    .cred-icon {
      width: 36px; height: 36px;
      background: rgba(240,165,0,0.10);
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 16px;
      margin-right: 14px;
      flex-shrink: 0;
    }
    .cred-label {
      font-size: 11px;
      font-weight: 600;
      color: #555b72;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 2px;
    }
    .cred-value {
      font-size: 14px;
      font-weight: 600;
      color: #f0f2f8;
      font-family: 'Courier New', monospace;
      word-break: break-all;
    }
    .cred-value.password { color: #f0a500; letter-spacing: 1px; }

    /* Divider */
    .divider {
      height: 1px;
      background: #2a2f42;
      margin: 4px 0 24px;
    }

    /* CTA Button */
    .cta-wrap { text-align: center; margin-bottom: 28px; }
    .cta-btn {
      display: inline-block;
      background: linear-gradient(135deg, #f0a500, #e07b00);
      color: #111 !important;
      font-size: 15px;
      font-weight: 700;
      text-decoration: none;
      padding: 14px 36px;
      border-radius: 9px;
      letter-spacing: 0.2px;
    }

    /* Warning note */
    .note {
      background: rgba(240,165,0,0.07);
      border: 1px solid rgba(240,165,0,0.20);
      border-radius: 8px;
      padding: 14px 18px;
      font-size: 13px;
      color: #f0a500;
      line-height: 1.55;
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }
    .note-icon { flex-shrink: 0; font-size: 16px; margin-top: 1px; }

    /* Footer */
    .footer {
      text-align: center;
      margin-top: 28px;
      padding: 20px 40px 24px;
      border-top: 1px solid #2a2f42;
    }
    .footer p {
      font-size: 12.5px;
      color: #555b72;
      line-height: 1.6;
    }
    .footer a { color: #4f8ef7; text-decoration: none; }

    .bottom-note {
      text-align: center;
      margin-top: 24px;
      font-size: 12px;
      color: #3a3f55;
    }
  </style>
</head>
<body>
<div class="wrapper">

  <!-- Brand -->
  <div class="brand">
    <span class="brand-logo">&gt;URL&lt;</span>
    <span class="brand-name">Sembark URL Shortner</span>
  </div>

  <!-- Card -->
  <div class="card">
    <div class="card-top-bar"></div>

    <div class="card-body">
      <div class="greeting">Welcome, <span>{{ $mailData['name'] }}</span> 👋</div>
      <p class="intro">
        Your account has been created on <strong style="color:#f0f2f8;">Sembark URL Shortner</strong>.
        Below are your login credentials. Please use them to sign in and change your password immediately after your first login.
      </p>

      <!-- Credentials -->
      <div class="credentials">
        <div class="credentials-title">Your Login Credentials</div>

        <div class="cred-row">
          <div class="cred-icon">✉️</div>
          <div>
            <div class="cred-label">Email Address</div>
            <div class="cred-value">{{ $mailData['email'] }}</div>
          </div>
        </div>

        <div class="divider"></div>

        <div class="cred-row">
          <div class="cred-icon">🔑</div>
          <div>
            <div class="cred-label">Temporary Password</div>
            <div class="cred-value password">{{ $mailData['password'] }}</div>
          </div>
        </div>
      </div>

      <!-- CTA -->
      <div class="cta-wrap">
        <a href="{{ $mailData['login_link'] }}" class="cta-btn">Login to Your Account →</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>