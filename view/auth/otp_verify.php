<?php
// view/auth/otp_verify.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['reg_otp']) || !isset($_SESSION['pending_reg_data'])) {
    header('Location: register.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MySchool – Verify Registration</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='25' fill='%23004ac6'/%3E%3Ctext x='50%25' y='55%25' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-size='60' font-weight='800' fill='%23ffffff'%3ES%3C/text%3E%3C/svg%3E">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* ── Lumina Professional Design System Color Profile ── */
            --surface: #f7f9fb;
            --surface-container-lowest: #ffffff;
            --surface-container-low: #f2f4f6;
            --on-surface: #191c1e;
            --on-surface-variant: #434655;
            --outline: #737686;
            --outline-variant: #c3c6d7;
            --primary: #004ac6;
            --on-primary: #ffffff;
            --primary-container: #2563eb;
            --on-primary-fixed: #00174b;
            --primary-fixed: #dbe1ff;
            --primary-fixed-dim: #b4c5ff;
            --error: #ba1a1a;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Manrope', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--on-surface);
            background: radial-gradient(circle at 15% 20%, rgba(219, 225, 255, 0.85) 0%, transparent 45%),
                        radial-gradient(circle at 85% 80%, rgba(234, 221, 255, 0.75) 0%, transparent 45%),
                        var(--surface);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .otp-card-container {
            background: var(--surface-container-lowest);
            border: 1px solid var(--outline-variant);
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 74, 198, 0.08);
            width: 100%;
            max-width: 440px;
            padding: 40px 36px;
            text-align: center;
        }

        .otp-badge-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: var(--primary-fixed);
            color: var(--primary);
            font-size: 1.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            border: 1px solid var(--primary-fixed-dim);
        }

        .otp-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--on-primary-fixed);
            margin-bottom: 8px;
            letter-spacing: -0.03em;
        }

        .otp-subtitle {
            font-size: 0.88rem;
            color: var(--on-surface-variant);
            margin-bottom: 26px;
            line-height: 1.5;
        }

        .otp-input-styled {
            width: 100%;
            padding: 14px 16px;
            text-align: center;
            font-size: 1.8rem;
            letter-spacing: 12px;
            font-weight: 800;
            color: var(--primary);
            background: var(--surface-container-low);
            border: 2px solid var(--outline-variant);
            border-radius: 14px;
            transition: all 0.2s ease;
            margin-bottom: 20px;
        }

        .otp-input-styled:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--surface-container-lowest);
            box-shadow: 0 0 0 4px rgba(0, 74, 198, 0.15);
        }

        .btn-verify-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-container) 100%);
            color: var(--on-primary);
            border: none;
            border-radius: 11px;
            font-size: 0.98rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 8px 22px rgba(0, 74, 198, 0.30);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-verify-submit:hover {
            opacity: 0.96;
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(0, 74, 198, 0.38);
            color: var(--on-primary);
        }

        .demo-otp-banner {
            background: var(--surface-container-low);
            border: 1px dashed var(--primary-fixed-dim);
            border-radius: 10px;
            padding: 10px 14px;
            margin-top: 20px;
            font-size: 0.82rem;
            color: var(--primary);
            font-weight: 700;
        }

        .otp-footer {
            margin-top: 20px;
            font-size: 0.86rem;
            color: var(--on-surface-variant);
        }

        .otp-footer a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .otp-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="otp-card-container">
        <div class="otp-badge-icon">
            <i class="bi bi-shield-check"></i>
        </div>

        <h2 class="otp-title">Verify OTP Code</h2>
        <p class="otp-subtitle">Enter the 6-digit verification code sent to your registered contact details.</p>

        <?php if (isset($_SESSION['otp_error'])): ?>
            <div class="alert alert-danger rounded-3 mb-3 py-2 px-3 small d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                <span><?php echo $_SESSION['otp_error']; unset($_SESSION['otp_error']); ?></span>
            </div>
        <?php endif; ?>

        <form action="../../controller/AuthController.php?action=verify_otp" method="POST">
            <input type="text" name="otp" class="otp-input-styled" maxlength="6" placeholder="••••••" required autofocus autocomplete="one-time-code">
            
            <button type="submit" class="btn-verify-submit">
                <span>Confirm &amp; Activate Account</span>
                <i class="bi bi-arrow-right"></i>
            </button>

            <!-- Demo helper -->
            <div class="demo-otp-banner">
                <i class="bi bi-info-circle me-1"></i> Demo Environment OTP: <strong><?php echo htmlspecialchars($_SESSION['reg_otp']); ?></strong>
            </div>

            <div class="otp-footer">
                Entered wrong email? <a href="register.php">Restart Registration</a>
            </div>
        </form>
    </div>
</body>

</html>