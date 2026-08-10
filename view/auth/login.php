<?php
// view/auth/login.php
require_once '../../config/config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php?page=dashboard');
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../../controller/AuthController.php';
    $auth = new AuthController();
    $auth->login($_POST['email'], $_POST['password']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySchool – Smart Campus ERP</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='25' fill='%23004ac6'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='60' font-weight='800' fill='%23ffffff'%3ES%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --platform-dark: #07132b;
            --platform-navy: #0e2d62;
            --platform-surface: #f7f9fb;
            --platform-card: #ffffff;
            --primary: #004ac6;
            --primary-container: #2563eb;
            --primary-light: #eff6ff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-light: #e2e8f0;
            --border-dark: rgba(255, 255, 255, 0.12);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
        }

        body {
            font-family: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-dark);
            background: #ffffff;
            display: flex;
            align-items: stretch;
        }

        .auth-split-layout {
            display: flex;
            width: 100vw;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
        }

        /* ── LEFT SHOWCASE PANE (Zero Scroll & Proportional Fill) ── */
        .showcase-pane {
            flex: 1.3;
            background: #000a1b;
            padding: clamp(24px, 4vh, 48px) clamp(32px, 4.5vw, 68px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            color: #ffffff;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            overflow: hidden;
        }

        .showcase-pane::before {
            content: '';
            position: absolute;
            top: -15%;
            left: -15%;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        .showcase-pane::after {
            content: '';
            position: absolute;
            bottom: -15%;
            right: -15%;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(106, 30, 219, 0.20) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: clamp(14px, 2.4vh, 24px);
            position: relative;
            z-index: 2;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-badge {
            width: clamp(40px, 5.2vh, 46px);
            height: clamp(40px, 5.2vh, 46px);
            border-radius: 12px;
            background: linear-gradient(135deg, #004ac6 0%, #2563eb 100%);
            color: #ffffff;
            font-size: clamp(1.3rem, 2.5vh, 1.5rem);
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 74, 198, 0.40);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-title {
            font-size: clamp(1.5rem, 2.8vh, 1.75rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #ffffff;
        }

        .brand-title span {
            color: #60a5fa;
        }

        .system-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 5px 12px;
            border-radius: 9999px;
            font-size: clamp(0.70rem, 1.3vh, 0.76rem);
            font-weight: 600;
            color: rgba(255, 255, 255, 0.90);
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(34, 197, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .category-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: rgba(0, 74, 198, 0.35);
            border: 1px solid rgba(96, 165, 250, 0.4);
            color: #93c5fd;
            font-size: clamp(0.68rem, 1.25vh, 0.74rem);
            font-weight: 800;
            border-radius: 9999px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: clamp(10px, 1.8vh, 18px);
            width: fit-content;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: clamp(1.85rem, 3.4vh, 2.45rem);
            font-weight: 800;
            line-height: 1.22;
            letter-spacing: -0.03em;
            color: #ffffff;
            margin-bottom: clamp(8px, 1.5vh, 14px);
            position: relative;
            z-index: 2;
        }

        .hero-title .highlight {
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }

        .hero-subtitle {
            color: rgba(255, 255, 255, 0.78);
            font-size: clamp(0.84rem, 1.55vh, 0.94rem);
            line-height: 1.58;
            margin-bottom: clamp(14px, 2.6vh, 26px);
            max-width: 560px;
            position: relative;
            z-index: 2;
        }

        /* ── FEATURE CARDS (Responsive Height & Zero Scroll) ── */
        .showcase-cards-stack {
            display: flex;
            flex-direction: column;
            gap: clamp(10px, 1.6vh, 14px);
            max-width: 580px;
            position: relative;
            z-index: 2;
            margin-bottom: clamp(10px, 2vh, 18px);
        }

        .interactive-card {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 14px;
            padding: clamp(10px, 1.6vh, 15px) clamp(14px, 1.6vw, 18px);
            display: flex;
            align-items: center;
            gap: 14px;
            transition: all 0.2s ease;
        }

        .interactive-card:hover {
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(96, 165, 250, 0.45);
            transform: translateY(-1px);
        }

        .card-icon-box {
            width: clamp(38px, 4.8vh, 44px);
            height: clamp(38px, 4.8vh, 44px);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: clamp(1.15rem, 2.2vh, 1.3rem);
            flex-shrink: 0;
        }

        .icon-blue {
            background: rgba(37, 99, 235, 0.28);
            color: #93c5fd;
            border: 1px solid rgba(96, 165, 250, 0.4);
        }

        .icon-purple {
            background: rgba(124, 58, 237, 0.28);
            color: #c4b5fd;
            border: 1px solid rgba(167, 139, 250, 0.4);
        }

        .icon-emerald {
            background: rgba(22, 163, 74, 0.28);
            color: #86efac;
            border: 1px solid rgba(74, 222, 128, 0.4);
        }

        .card-details {
            flex-grow: 1;
        }

        .card-details h6 {
            font-size: clamp(0.88rem, 1.6vh, 0.96rem);
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-details p {
            font-size: clamp(0.75rem, 1.35vh, 0.82rem);
            color: rgba(255, 255, 255, 0.72);
            margin: 0;
            line-height: 1.42;
        }

        .mini-stat-pill {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
        }

        .showcase-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: clamp(10px, 1.8vh, 16px);
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            font-size: clamp(0.76rem, 1.35vh, 0.82rem);
            color: rgba(255, 255, 255, 0.75);
            position: relative;
            z-index: 2;
        }

        .stars-group {
            color: #fbbf24;
            font-size: 0.90rem;
            display: inline-flex;
            gap: 2px;
        }

        /* ── RIGHT SIGN IN PANE (Zero Scroll & Clean Layout) ── */
        .auth-pane {
            flex: 1;
            background: var(--platform-card);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: clamp(24px, 4vh, 48px) clamp(28px, 4vw, 56px);
            overflow: hidden;
        }

        .auth-box {
            width: 100%;
            max-width: 410px;
        }

        .auth-header {
            margin-bottom: clamp(14px, 2.4vh, 22px);
        }

        .auth-title {
            font-size: clamp(1.75rem, 3.2vh, 2.15rem);
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
            letter-spacing: -0.03em;
        }

        .auth-desc {
            font-size: clamp(0.82rem, 1.4vh, 0.88rem);
            color: var(--text-muted);
            margin: 0;
        }

        /* Role Switcher */
        .role-switcher {
            display: flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 10px;
            margin-bottom: clamp(12px, 2vh, 18px);
            gap: 3px;
            border: 1px solid var(--border-light);
        }

        .role-btn {
            flex: 1;
            padding: clamp(5px, 1vh, 7px) 10px;
            font-size: 0.80rem;
            font-weight: 700;
            color: #64748b;
            background: transparent;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .role-btn.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 6px rgba(0, 74, 198, 0.12);
        }

        .form-group-wrap {
            margin-bottom: clamp(10px, 1.6vh, 14px);
        }

        .form-label-styled {
            font-size: clamp(0.78rem, 1.35vh, 0.84rem);
            font-weight: 700;
            color: #334155;
            margin-bottom: 4px;
            display: block;
        }

        .form-label-styled .req-star {
            color: #dc2626;
            margin-right: 2px;
        }

        .input-field-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-field-container .input-icon-lead {
            position: absolute;
            left: 12px;
            font-size: 1.05rem;
            color: #94a3b8;
            pointer-events: none;
        }

        .input-control-styled {
            width: 100%;
            padding: clamp(8px, 1.3vh, 11px) 14px clamp(8px, 1.3vh, 11px) 38px;
            font-size: 0.88rem;
            border-radius: 10px;
            border: 1.5px solid var(--border-light);
            background: #ffffff;
            color: var(--text-dark);
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .input-control-styled:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 74, 198, 0.14);
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.05rem;
            cursor: pointer;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: #475569;
        }

        .form-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: clamp(8px, 1.4vh, 12px) 0 clamp(12px, 2vh, 18px);
            font-size: clamp(0.78rem, 1.3vh, 0.84rem);
        }

        .form-check-input {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            border: 1.5px solid #cbd5e1;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: #334155;
            font-weight: 600;
            margin-left: 5px;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.15s;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit-action {
            width: 100%;
            padding: clamp(9px, 1.4vh, 12px);
            background: linear-gradient(135deg, #004ac6 0%, #2563eb 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: clamp(0.88rem, 1.5vh, 0.94rem);
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 74, 198, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s ease;
        }

        .btn-submit-action:hover {
            opacity: 0.96;
            transform: translateY(-1px);
            box-shadow: 0 8px 22px rgba(0, 74, 198, 0.36);
            color: #ffffff;
        }

        .divider-styled {
            display: flex;
            align-items: center;
            margin: clamp(10px, 1.6vh, 16px) 0;
        }

        .divider-styled hr {
            flex-grow: 1;
            border: none;
            border-top: 1px solid var(--border-light);
            margin: 0;
        }

        .divider-styled span {
            padding: 0 10px;
            color: #94a3b8;
            font-size: 0.74rem;
            font-weight: 600;
        }

        .btn-guest-action {
            width: 100%;
            padding: clamp(8px, 1.2vh, 10px);
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid var(--border-light);
            border-radius: 10px;
            font-size: clamp(0.82rem, 1.4vh, 0.88rem);
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s ease;
        }

        .btn-guest-action:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--primary);
        }

        .btn-guest-action i {
            font-size: 1.05rem;
            color: var(--primary);
        }

        /* Demo credentials pill */
        .demo-credentials-pill {
            background: #f8faff;
            border: 1px dashed #bfdbfe;
            border-radius: 8px;
            padding: clamp(6px, 1vh, 8px) 12px;
            margin-top: clamp(10px, 1.5vh, 14px);
            font-size: 0.75rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: background 0.15s;
        }

        .demo-credentials-pill:hover {
            background: #eff6ff;
        }

        .register-footer {
            text-align: center;
            margin-top: clamp(10px, 1.6vh, 14px);
            font-size: clamp(0.78rem, 1.35vh, 0.84rem);
            color: var(--text-muted);
        }

        .register-footer a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .security-badge {
            margin-top: clamp(8px, 1.2vh, 12px);
            text-align: center;
            font-size: 0.70rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 991px) {
            html, body, .auth-split-layout {
                height: auto;
                max-height: none;
                overflow-y: auto;
            }

            .showcase-pane {
                display: none;
            }

            .auth-pane {
                flex: 1;
                padding: 40px 24px;
                overflow-y: auto;
            }
        }
    </style>
</head>

<body>
    <div class="auth-split-layout">

        <!-- ── LEFT SHOWCASE PANE (Platform Midnight Navy & Royal Blue) ── -->
        <div class="showcase-pane">
            <div>
                <!-- Brand Nav -->
                <div class="brand-nav">
                    <a href="../../index.php" class="brand-box">
                        <div class="brand-badge">S</div>
                        <div class="brand-title">My<span>School</span></div>
                    </a>
                    <div class="system-status-pill">
                        <span class="pulse-dot"></span>
                        <span>Cloud ERP v3.2 Active</span>
                    </div>
                </div>

                <!-- Category Pill -->
                <div class="category-pill">
                    <i class="bi bi-lightning-charge-fill"></i> Smart Campus ERP &amp; Academics
                </div>

                <!-- Hero Title -->
                <h1 class="hero-title">
                    Empowering Modern Education
                    <span class="highlight">With Intelligent Automation</span>
                </h1>

                <!-- Hero Subtitle -->
                <p class="hero-subtitle">
                    Streamline your institution workflows, student information, daily attendance tracking, multi-period fee collection, examinations, and timetable allocations seamlessly in one unified platform.
                </p>

                <!-- Interactive Preview Cards -->
                <div class="showcase-cards-stack">
                    <div class="interactive-card">
                        <div class="card-icon-box icon-blue">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div class="card-details">
                            <h6>
                                <span>Student Information &amp; SIM</span>
                                <span class="mini-stat-pill">5,200+ Enrolled</span>
                            </h6>
                            <p>Complete lifecycle management, guardian portals, documents, and academic history.</p>
                        </div>
                    </div>

                    <div class="interactive-card">
                        <div class="card-icon-box icon-purple">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <div class="card-details">
                            <h6>
                                <span>Academic Programs &amp; Scheduling</span>
                                <span class="mini-stat-pill">8 Departments</span>
                            </h6>
                            <p>Automated timetable scheduling, course syllabus, and faculty allocations.</p>
                        </div>
                    </div>

                    <div class="interactive-card">
                        <div class="card-icon-box icon-emerald">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div class="card-details">
                            <h6>
                                <span>Fee &amp; Financial Automation</span>
                                <span class="mini-stat-pill text-success fw-bold">Instant Receipts</span>
                            </h6>
                            <p>Automated tuition fees, late fines calculation, transaction logs, and financial reports.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Showcase Footer -->
            <div class="showcase-footer">
                <div class="d-flex align-items-center gap-2">
                    <span class="stars-group">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </span>
                    <span class="fw-semibold">Trusted by 120+ Institutions</span>
                </div>
                <span>99.9% Uptime SLA</span>
            </div>
        </div>

        <!-- ── RIGHT SIGN IN PANE ── -->
        <div class="auth-pane">
            <div class="auth-box">
                <div class="auth-header">
                    <h2 class="auth-title">Welcome Back</h2>
                    <p class="auth-desc">Enter your credentials to access your administration console.</p>
                </div>

                <?php if (isset($_SESSION['login_error'])): ?>
                    <div class="alert alert-danger rounded-3 mb-2 py-1 px-2 small d-flex align-items-center gap-2" style="font-size: 0.78rem;">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                        <span><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <!-- Email Field -->
                    <div class="form-group-wrap">
                        <label class="form-label-styled"><span class="req-star">*</span>Email Address</label>
                        <div class="input-field-container">
                            <i class="bi bi-envelope input-icon-lead"></i>
                            <input type="email" name="email" id="emailInput" class="input-control-styled" placeholder="name@institution.edu" required autocomplete="off">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group-wrap">
                        <label class="form-label-styled"><span class="req-star">*</span>Password</label>
                        <div class="input-field-container">
                            <i class="bi bi-lock input-icon-lead"></i>
                            <input type="password" name="password" id="passwordInput" class="input-control-styled" placeholder="••••••••" required autocomplete="off">
                            <button type="button" class="password-toggle" id="togglePasswordBtn" aria-label="Toggle password visibility">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Options Row -->
                    <div class="form-meta-row">
                        <div class="form-check p-0 m-0 d-flex align-items-center">
                            <input class="form-check-input ms-0" type="checkbox" id="rememberMe" checked>
                            <label class="form-check-label" for="rememberMe">Remember Me</label>
                        </div>
                        <a href="otp_verify.php" class="forgot-link">Forgot Password?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-action">
                        <span>Sign In to Dashboard</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>

                    <!-- Divider -->
                    <div class="divider-styled">
                        <hr><span>OR</span><hr>
                    </div>

                    <!-- Guest Admin Button -->
                    <a href="../../controller/AuthController.php?action=guest" class="btn-guest-action">
                        <i class="bi bi-person-badge"></i>
                        <span>Explore As a Guest Admin</span>
                    </a>

                    <!-- Register Link -->
                    <div class="register-footer">
                        Don't have an account? <a href="register.php">Register Your Institution</a>
                    </div>

                    <div class="security-badge">
                        <i class="bi bi-shield-check text-success"></i>
                        <span>256-Bit SSL Encrypted &amp; SOC2 Compliant</span>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Interactive Scripts -->
    <script>
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('passwordInput');
        const passIcon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passInput && passIcon) {
            toggleBtn.addEventListener('click', function() {
                if (passInput.type === 'password') {
                    passInput.type = 'text';
                    passIcon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    passInput.type = 'password';
                    passIcon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        }
    </script>
</body>

</html>