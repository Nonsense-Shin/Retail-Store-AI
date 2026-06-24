<?php
// dashboard.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Perimeter Guardrail: Boot unauthenticated session hijackers
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header("Location: login.html?error=unauthorized_access");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Dashboard</title>
    <link rel="stylesheet" href="static/css/style.css">
    <style>
        /* Orange and White Theme Extension Specific to User Panel Metrics */
        .btn-orange {
            background-color: #ff6600;
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.95rem;
            box-shadow: 0 4px 20px rgba(255, 102, 0, 0.25);
            transition: all 0.2s ease;
        }
        .btn-orange:hover { background-color: #e05500; transform: translateY(-1px); }
        .logout-link { color: #ff6600; text-decoration: none; font-size: 0.9rem; }
        .logout-link:hover { text-decoration: underline; }
        .ai-gateway-card {
            background: #18181b;
            border: 1px solid #ff6600;
            padding: 2rem;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }
        .ai-gateway-card h3 {
            margin-bottom: 0.5rem;
        }
        .ai-gateway-card p {
            max-width: 440px;
            color: #c7c7c7;
            line-height: 1.55;
        }
    </style>
</head>
<body>
    <canvas id="bgCanvas" class="bg-canvas" aria-hidden="true"></canvas>

    <div class="top-ribbon">
        <div class="ribbon-inner">
            <a href="index.html">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="login.html">Login</a>
            <a href="signup.html">Sign Up</a>
            <a href="auth/logout.php">Logout</a>
        </div>
    </div>

    <nav class="navbar dashboard-navbar">
        <a href="index.html" class="nav-logo">Shin's Portal</a>
        <ul class="nav-links">
            <li><span class="nav-note">Account: <?php echo htmlspecialchars($_SESSION['username']); ?></span></li>
            <li><a href="auth/logout.php" class="logout-link">TERMINATE_SESSION</a></li>
        </ul>
    </nav>

    <main class="catalog-container dashboard-page">
        <div class="dashboard-floaters" aria-hidden="true">
            <span class="floating-ring ring-1"></span>
            <span class="floating-ring ring-2"></span>
            <span class="floating-ring ring-3"></span>
            <span class="floating-dot dot-1"></span>
            <span class="floating-dot dot-2"></span>
            <span class="floating-dot dot-3"></span>
        </div>

        <div class="dashboard-banner">
            <h1>Secure Operations Portal</h1>
            <p>Session state verified. Relational warehouse paths are nominal. Welcome back, agent.</p>
            <div class="banner-meta">
                <span class="live-pill">LIVE</span>
                <span class="meta-item">Network: Green</span>
                <span class="meta-item">Threat level: Low</span>
            </div>
        </div>

        <h2 class="catalog-title">Account Infrastructure Details</h2>
        <p class="subtle-text">Use this dashboard panel to track consumer order metrics, manage store profiles, or access systemic tools.</p>

        <div class="dashboard-summary-grid">
            <article class="stats-card">
                <span class="card-label">Active Stores</span>
                <strong class="card-value">24</strong>
                <span class="card-footnote">+12% this week</span>
            </article>
            <article class="stats-card">
                <span class="card-label">Live Requests</span>
                <strong class="card-value">8</strong>
                <span class="card-footnote">Processing now</span>
            </article>
            <article class="stats-card">
                <span class="card-label">Alerts</span>
                <strong class="card-value">2</strong>
                <span class="card-footnote">All stable</span>
            </article>
        </div>

        <section class="dashboard-activity-panel">
            <div class="activity-card floating-card">
                <span class="activity-label">Realtime activity</span>
                <strong>6 new updates</strong>
                <p>Orders, payments and system checks are refreshing in real time.</p>
                <span class="activity-badge">FLOATING</span>
            </div>
            <div class="activity-card heartbeat-card">
                <span class="activity-label">System heartbeat</span>
                <div class="heartbeat-line"><span></span></div>
                <p>Current pulse is stable and connected to all storefront nodes.</p>
            </div>
        </section>

        <div class="ai-gateway-card">
            <div>
                <h3>Shin-AI Interface</h3>
                <p>We're here for your assistance.</p>
            </div>
            <a href="ai_terminal.html" class="btn-orange">LAUNCH AI</a>
        </div>
    </main>
    <script src="static/js/app.js"></script>
</body>
</html>