<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - LYNK</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="white" opacity="0.05"/><circle cx="80" cy="40" r="1" fill="white" opacity="0.03"/><circle cx="40" cy="80" r="1" fill="white" opacity="0.04"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .logo {
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .logo h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
            background: linear-gradient(45deg, #fff, #e0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .menu-section {
            margin-bottom: 30px;
        }

        .menu-title {
            padding: 0 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            color: rgba(255,255,255,0.6);
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            margin: 2px 10px;
            border-radius: 12px;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
            backdrop-filter: blur(10px);
        }

        .menu-item.active {
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            border: 1px solid rgba(255,255,255,0.2);
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            opacity: 0.8;
        }

        .notification-badge {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;
            box-shadow: 0 2px 8px rgba(255,107,107,0.4);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: rgba(255,255,255,0.1);
            padding: 20px 25px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .notification-btn {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .notification-btn:hover {
            transform: scale(1.1);
        }

        /* Profile Section */
        .profile-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 25px;
            flex: 1;
            margin-right: 20px;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 24px;
            box-shadow: 0 8px 25px rgba(99,102,241,0.3);
        }

        .profile-details h3 {
            color: white;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .profile-link {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }

        .earnings-card {
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 20px;
            padding: 25px;
            color: white;
            min-width: 280px;
            position: relative;
            overflow: hidden;
        }

        .earnings-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { transform: translateX(100%); opacity: 0; }
            50% { transform: translateX(-100%); opacity: 1; }
        }

        .earnings-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: 500;
        }

        .earnings-amount {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .payout-info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 12px;
            margin-top: 15px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .action-btn {
            background: linear-gradient(135deg, rgba(255,255,255,0.2), rgba(255,255,255,0.1));
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 15px 25px;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, rgba(255,255,255,0.3), rgba(255,255,255,0.15));
        }

        /* Chart Section */
        .chart-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .chart-title {
            color: white;
            font-size: 20px;
            font-weight: 600;
        }

        .date-selector {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
        }

        .stats-display {
            display: flex;
            gap: 40px;
            margin-bottom: 25px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .stat-dot.views { background: #fbbf24; }
        .stat-dot.clicks { background: #10b981; }

        .stat-label {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }

        .stat-value {
            color: white;
            font-size: 32px;
            font-weight: 700;
            margin-left: 10px;
        }

        .chart-placeholder {
            height: 200px;
            background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.5);
            border: 1px dashed rgba(255,255,255,0.2);
        }

        /* Bottom Stats */
        .bottom-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 25px;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.sales { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-icon.blocks { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
        .stat-icon.affiliate { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stat-icon.orders { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

        .stat-card-title {
            color: rgba(255,255,255,0.8);
            font-size: 14px;
            font-weight: 500;
        }

        .stat-card-value {
            color: white;
            font-size: 28px;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .profile-section {
                flex-direction: column;
                gap: 20px;
            }
            
            .profile-card {
                margin-right: 0;
            }
            
            .earnings-card {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h1>LYNK</h1>
            </div>
            
            <div class="menu-section">
                <div class="menu-title">MENU</div>
                <a href="#" class="menu-item active">
                    <span class="menu-icon">🏠</span>
                    Home
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🔗</span>
                    My Lynk
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🎨</span>
                    Appearance
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">📊</span>
                    Statistics
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">📦</span>
                    Orders
                    <span class="notification-badge">8</span>
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🛒</span>
                    My Purchase
                    <span class="notification-badge">3</span>
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🎓</span>
                    Tutorials
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">⚙️</span>
                    Settings
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">MARKETING TOOLS</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">👥</span>
                    Affiliates
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">📧</span>
                    E-Mail Marketing
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">💬</span>
                    WhatsApp Blast
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🤖</span>
                    Automate Workflow
                    <span style="background: #ff6b6b; color: white; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: auto;">Beta</span>
                </a>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🎫</span>
                    Vouchers
                </a>
            </div>

            <div style="margin-top: auto; padding: 20px;">
                <a href="#" class="menu-item">
                    <span class="menu-icon">🚪</span>
                    Logout
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 class="page-title">Home</h1>
                <div class="notification-btn">🔔</div>
            </div>

            <!-- Profile Section -->
            <div class="profile-section">
                <div class="profile-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <div style="color: rgba(255,255,255,0.8);">Account</div>
                        <button style="background: linear-gradient(135deg, #10b981, #059669); border: none; color: white; padding: 8px 16px; border-radius: 20px; font-size: 12px; cursor: pointer;">
                            ⬆ Upgrade to PRO
                        </button>
                    </div>
                    
                    <div class="profile-info">
                        <div class="profile-avatar">R</div>
                        <div class="profile-details">
                            <h3>rido</h3>
                            <div class="profile-link">https://lynk.id/todd.d61</div>
                        </div>
                        <button style="background: none; border: 1px solid rgba(255,255,255,0.3); color: white; padding: 8px 16px; border-radius: 10px; cursor: pointer; margin-left: auto;">
                            📤 Share
                        </button>
                    </div>

                    <div style="margin-top: 25px; color: white; font-weight: 600;">Start creating now!</div>
                </div>

                <div class="earnings-card">
                    <div class="earnings-title">
                        💎 Earnings 👁
                    </div>
                    <div class="earnings-amount">IDR ——————</div>
                    <div style="color: rgba(255,255,255,0.8); margin-bottom: 15px;">Payout Setting Page</div>
                    
                    <div class="payout-info">
                        <div style="font-weight: 600; margin-bottom: 5px;">PayMe link</div>
                        <div style="color: rgba(255,255,255,0.8); font-size: 14px;">Verify your account to activate</div>
                    </div>
                    
                    <div style="position: absolute; top: 20px; right: 20px; font-size: 24px;">📤</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="action-btn">🔗 Add Link</button>
                <button class="action-btn">📁 Digital Product</button>
                <button class="action-btn">📝 Blog Content</button>
                <button class="action-btn">🎥 Course Video</button>
                <button class="action-btn">🎵 Media Kit</button>
            </div>

            <!-- Chart Section -->
            <div class="chart-section">
                <div class="chart-header">
                    <h2 class="chart-title">Total Views & Clicks</h2>
                    <div class="date-selector">📅 Select Date...</div>
                </div>

                <div class="stats-display">
                    <div class="stat-item">
                        <div class="stat-dot views"></div>
                        <span class="stat-label">Views</span>
                        <span class="stat-value">0</span>
                    </div>
                    <div class="stat-item">
                        <div class="stat-dot clicks"></div>
                        <span class="stat-label">Clicks</span>
                        <span class="stat-value">0</span>
                    </div>
                </div>

                <div class="chart-placeholder">
                    📊 Interactive Chart Area
                </div>
            </div>

            <!-- Bottom Stats -->
            <div class="bottom-stats">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon sales">📈</div>
                        <div>
                            <div class="stat-card-title">Lifetime Sales (IDR)</div>
                            <div class="stat-card-value">0</div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon blocks">🧱</div>
                        <div>
                            <div class="stat-card-title">My Blocks</div>
                            <div class="stat-card-value">0</div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon affiliate">👥</div>
                        <div>
                            <div class="stat-card-title">Affiliate Products</div>
                            <div class="stat-card-value">0</div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orders">🛍️</div>
                        <div>
                            <div class="stat-card-title">Lifetime Orders</div>
                            <div class="stat-card-value">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>