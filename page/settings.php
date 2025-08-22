
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../bbs/login.php');
    exit;
}
require_once '../config/database.php';

// Function to fetch current user settings (expanded with more data)
function getUserSettings($userId) {
    // In real, query DB for all settings
    return [
        'profile' => [
            'username' => $_SESSION['username'],
            'email' => 'user@example.com',
            'full_name' => 'John Doe',
            'bio' => 'Crypto enthusiast and trader.',
            'profile_picture' => '/assets/default-avatar.png',
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'phone_number' => '+1-123-456-7890',
            'address' => '123 Crypto Street, Blockchain City',
            'city' => 'Blockchain City',
            'state' => 'Crypto State',
            'zip_code' => '12345',
            'country' => 'USA',
            'language' => 'English',
            'timezone' => 'UTC',
            'website' => 'https://example.com',
            'social_links' => [
                'twitter' => '@johndoe',
                'linkedin' => 'john-doe',
                'github' => 'johndoe',
                'facebook' => 'john.doe',
                'instagram' => 'john_doe',
                'telegram' => '@john_doe',
                'discord' => 'john#1234',
            ],
            'occupation' => 'Trader',
            'interests' => ['crypto', 'blockchain', 'ai', 'finance', 'tech', 'gaming', 'sports', 'music', 'travel', 'food'],
            'favorite_quote' => 'HODL!',
        ],
        'security' => [
            'two_factor_enabled' => true,
            'two_factor_method' => 'app', // app, sms, email, hardware
            'password_last_changed' => '2025-07-01',
            'login_attempts' => 0,
            'ip_whitelist' => ['192.168.1.1', '10.0.0.1', '172.16.0.1', '8.8.8.8'],
            'session_timeout' => 30, // minutes
            'require_email_verification' => true,
            'biometric_login' => false,
            'hardware_key' => false,
            'password_strength' => 'strong',
            'auto_logout_after_inactivity' => true,
            'email_on_login' => true,
            'block_suspicious_ips' => true,
            'vpn_detection' => false,
            'tor_block' => true,
            'proxy_block' => false,
            'login_history' => [
                ['date' => '2025-08-22 08:00:00', 'ip' => '192.168.1.1', 'device' => 'Chrome on Windows'],
                ['date' => '2025-08-21 09:30:00', 'ip' => '10.0.0.1', 'device' => 'Safari on iOS'],
                // Add more history entries
                ['date' => '2025-08-20 10:45:00', 'ip' => '172.16.0.1', 'device' => 'Firefox on Linux'],
                ['date' => '2025-08-19 11:00:00', 'ip' => '8.8.8.8', 'device' => 'Edge on Windows'],
                ['date' => '2025-08-18 12:15:00', 'ip' => '192.168.1.1', 'device' => 'Chrome on Android'],
                ['date' => '2025-08-17 13:30:00', 'ip' => '10.0.0.1', 'device' => 'Opera on Mac'],
                ['date' => '2025-08-16 14:45:00', 'ip' => '172.16.0.1', 'device' => 'Chrome on Windows'],
                ['date' => '2025-08-15 15:00:00', 'ip' => '8.8.8.8', 'device' => 'Safari on iOS'],
                ['date' => '2025-08-14 16:15:00', 'ip' => '192.168.1.1', 'device' => 'Firefox on Linux'],
                ['date' => '2025-08-13 17:30:00', 'ip' => '10.0.0.1', 'device' => 'Edge on Windows'],
                ['date' => '2025-08-12 18:45:00', 'ip' => '172.16.0.1', 'device' => 'Chrome on Android'],
                ['date' => '2025-08-11 19:00:00', 'ip' => '8.8.8.8', 'device' => 'Opera on Mac'],
                ['date' => '2025-08-10 20:15:00', 'ip' => '192.168.1.1', 'device' => 'Chrome on Windows'],
                ['date' => '2025-08-09 21:30:00', 'ip' => '10.0.0.1', 'device' => 'Safari on iOS'],
                ['date' => '2025-08-08 22:45:00', 'ip' => '172.16.0.1', 'device' => 'Firefox on Linux'],
                ['date' => '2025-08-07 23:00:00', 'ip' => '8.8.8.8', 'device' => 'Edge on Windows'],
                ['date' => '2025-08-06 00:15:00', 'ip' => '192.168.1.1', 'device' => 'Chrome on Android'],
                ['date' => '2025-08-05 01:30:00', 'ip' => '10.0.0.1', 'device' => 'Opera on Mac'],
                ['date' => '2025-08-04 02:45:00', 'ip' => '172.16.0.1', 'device' => 'Chrome on Windows'],
                ['date' => '2025-08-03 03:00:00', 'ip' => '8.8.8.8', 'device' => 'Safari on iOS'],
            ],
            'security_questions' => true,
            'recovery_email' => 'recovery@example.com',
            'anti_phishing_code' => 'MYSECRET',
        ],
        'notifications' => [
            'email_trade_alerts' => true,
            'email_balance_changes' => true,
            'email_security_alerts' => true,
            'email_newsletter' => false,
            'push_notifications' => true,
            'sms_alerts' => false,
            'notification_sound' => 'default',
            'notification_volume' => 80,
            'daily_summary_email' => true,
            'weekly_report' => true,
            'arbitrage_opportunity_alerts' => true,
            'price_threshold_alerts' => [
                'BTC' => ['above' => 70000, 'below' => 50000],
                'ETH' => ['above' => 4000, 'below' => 2000],
                'XRP' => ['above' => 1, 'below' => 0.3],
                // More assets
                'BNB' => ['above' => 600, 'below' => 400],
                'SOL' => ['above' => 200, 'below' => 100],
                'ADA' => ['above' => 2, 'below' => 1],
                'DOGE' => ['above' => 0.5, 'below' => 0.1],
                'SHIB' => ['above' => 0.00005, 'below' => 0.00001],
                'LINK' => ['above' => 30, 'below' => 15],
                'DOT' => ['above' => 40, 'below' => 20],
                'UNI' => ['above' => 50, 'below' => 25],
                'AAVE' => ['above' => 400, 'below' => 200],
                'MKR' => ['above' => 3000, 'below' => 1500],
                'COMP' => ['above' => 500, 'below' => 250],
                'YFI' => ['above' => 50000, 'below' => 25000],
                'SNX' => ['above' => 15, 'below' => 5],
                'UMA' => ['above' => 20, 'below' => 10],
            ],
            'volume_alerts' => true,
            'news_alerts' => false,
            'custom_alerts' => ['when BTC volatility > 5%', 'when new coin listed'],
            'notification_frequency' => 'immediate',
            'quiet_hours' => ['start' => '22:00', 'end' => '08:00'],
            'do_not_disturb' => false,
        ],
        'trading' => [
            'default_exchange' => 'Binance',
            'risk_level' => 'medium', // low, medium, high, custom
            'max_trade_amount' => 1000, // USDT
            'arbitrage_threshold' => 0.5, // %
            'auto_execute_trades' => true,
            'preferred_pairs' => ['XRP/USDT', 'ETH/BTC', 'BTC/USDT', 'ETH/USDT', 'XRP/ETH', 'XRP/BTC', 'BNB/USDT', 'SOL/USDT', 'ADA/USDT', 'DOGE/USDT', 'SHIB/USDT', 'LINK/USDT', 'DOT/USDT', 'UNI/USDT', 'AAVE/USDT', 'MKR/USDT', 'COMP/USDT', 'YFI/USDT', 'SNX/USDT', 'UMA/USDT'],
            'stop_loss_percentage' => 5,
            'take_profit_percentage' => 10,
            'trading_mode' => 'spot', // spot, futures, margin, options
            'leverage' => 5, // for futures/margin
            'custom_logic_enabled' => false,
            'custom_logic_code' => '# Enter custom Python code for trading logic here\n\nimport ccxt\n\nexchange = ccxt.binance()\n\n# Your logic',
            'backtest_results' => ['wins' => 45, 'losses' => 15, 'profit' => 2500, 'sharpe_ratio' => 1.5, 'max_drawdown' => 10, 'trades' => 60, 'win_rate' => 75],
            'position_sizing' => 'fixed', // fixed, percentage, kelly
            'position_size' => 2, // % of capital
            'trailing_stop' => true,
            'trailing_stop_percentage' => 2,
            'dca_enabled' => false, // Dollar Cost Averaging
            'dca_intervals' => ['1h', '4h', '1d'],
            'grid_trading' => false,
            'grid_levels' => 10,
            'martingale' => false,
            'martingale_multiplier' => 2,
            'hedging' => true,
            'iceberg_orders' => false,
            'twap' => false, // Time Weighted Average Price
            'vwap' => false, // Volume Weighted Average Price
            'slippage_tolerance' => 0.5, // %
            'gas_fee_limit' => 100, // gwei for ETH
            'priority_fee' => 2, // gwei
            'oracle_sources' => ['chainlink', 'pyth', 'custom'],
            'ai_trading_assistant' => true,
            'sentiment_analysis' => true,
            'news_impact_filter' => true,
            'social_media_signals' => true,
            'on_chain_analysis' => false,
            'whale_alerts' => true,
        ],
        'appearance' => [
            'theme' => 'light', // light, dark, auto, high_contrast, colorblind
            'font_size' => 'medium', // small, medium, large, extra_large
            'color_scheme' => 'blue', // blue, green, red, purple, orange, custom
            'custom_colors' => ['primary' => '#4e73df', 'secondary' => '#858796', 'accent' => '#1cc88a'],
            'dashboard_layout' => 'default', // default, compact, expanded, custom
            'chart_style' => 'line', // line, bar, candlestick, area, scatter
            'chart_theme' => 'default', // default, dark, light, colorful
            'date_format' => 'YYYY-MM-DD',
            'time_format' => '24h', // 12h, 24h
            'currency_display' => 'USD', // USD, EUR, KRW, JPY, BTC, ETH
            'number_format' => 'comma', // comma, dot, space
            'animation_enabled' => true,
            'sound_effects' => true,
            'voice_feedback' => false,
            'haptic_feedback' => true, // for mobile
            'reduced_motion' => false,
            'high_contrast' => false,
            'large_text' => false,
            'screen_reader_optimized' => true,
        ],
        'integrations' => [
            'telegram_bot' => false,
            'telegram_token' => '',
            'discord_webhook' => '',
            'slack_channel' => '',
            'email_forwarding' => false,
            'zapier_hooks' => ['trade_alert', 'balance_change'],
            'ifttt_applets' => ['price_alert', 'news_feed'],
            'google_calendar_sync' => false,
            'twitter_auto_post' => false,
            'twitter_api_key' => '',
            'linkedin_integration' => false,
            'facebook_messenger' => false,
            'whatsapp_business' => false,
            'signal_app' => false,
            'matrix_bridge' => false,
            'mastodon' => false,
            'reddit' => false,
            'tumblr' => false,
            'pinterest' => false,
            'youtube' => false,
            'twitch' => false,
            'spotify' => false, // for music during trading?
            'netflix' => false, // creative: trade while watching
            'smart_home' => false, // integrate with home devices, e.g., lights on profit
            'wearables' => false, // apple watch alerts
            'ar_glasses' => false, // creative: AR display of charts
        ],
        'privacy' => [
            'data_sharing' => false,
            'analytics_tracking' => true,
            'ad_personalization' => false,
            'public_profile' => false,
            'search_engine_indexing' => false,
            'location_tracking' => false,
            'camera_access' => false,
            'microphone_access' => false,
            'contacts_access' => false,
            'calendar_access' => false,
            'health_data' => false, // creative
            'biometric_data' => false,
            'anonymous_mode' => false,
            'data_encryption' => 'end_to_end',
            'data_retention' => '30_days',
            'third_party_sharing' => [],
        ],
        'billing' => [
            'subscription_plan' => 'pro', // free, basic, pro, enterprise
            'payment_method' => 'credit_card', // credit_card, paypal, crypto, bank_transfer
            'card_last4' => '1234',
            'card_expiry' => '12/2026',
            'billing_address' => '123 Billing St, Finance City, USA',
            'billing_city' => 'Finance City',
            'billing_state' => 'Finance State',
            'billing_zip' => '67890',
            'billing_country' => 'USA',
            'invoice_history' => [
                ['id' => 1, 'date' => '2025-08-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/1.pdf'],
                ['id' => 2, 'date' => '2025-07-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/2.pdf'],
                // Add more invoices
                ['id' => 3, 'date' => '2025-06-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/3.pdf'],
                ['id' => 4, 'date' => '2025-05-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/4.pdf'],
                ['id' => 5, 'date' => '2025-04-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/5.pdf'],
                ['id' => 6, 'date' => '2025-03-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/6.pdf'],
                ['id' => 7, 'date' => '2025-02-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/7.pdf'],
                ['id' => 8, 'date' => '2025-01-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/8.pdf'],
                ['id' => 9, 'date' => '2024-12-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/9.pdf'],
                ['id' => 10, 'date' => '2024-11-01', 'amount' => 49.99, 'status' => 'paid', 'invoice_pdf' => '/invoices/10.pdf'],
            ],
            'auto_renew' => true,
            'referral_code' => 'REF12345',
            'referred_users' => 3,
            'rewards_earned' => 150,
            'promo_codes' => ['DISCOUNT10', 'FREEMONTH'],
            'tax_id' => '123-45-6789',
            'vat_number' => 'EU123456789',
        ],
        'advanced' => [
            'api_rate_limit' => 1200, // per minute
            'custom_css' => 'body { background-color: #f0f0f0; }',
            'custom_js' => 'console.log("Custom JS loaded");',
            'debug_mode' => false,
            'beta_features' => true,
            'ai_assistant' => 'grok', // grok, chatgpt, claude, gemini, llama
            'voice_commands' => false,
            'vr_mode' => false, // creative: VR dashboard
            'holographic_display' => false, // creative: HoloLens integration
            'neural_link_integration' => false, // creative: Direct brain interface
            'quantum_computing_boost' => false, // creative: Use quantum for calculations
            'time_travel_debug' => false, // very creative: Simulate future trades
            'multiverse_trading' => false, // sci-fi: Trade in parallel universes
            'mind_reading_alerts' => false, // fun: Predict user thoughts
            'teleport_wallet' => false, // joke: Instant physical delivery
            'alien_tech_upgrade' => false, // humorous
            'log_level' => 'info', // debug, info, warn, error
            'cache_duration' => 300, // seconds
            'offline_mode' => false,
            'pwa_installed' => true,
            'service_worker' => true,
            'web3_wallet_connect' => false,
            'nft_avatar' => false,
        ],
        'support' => [
            'preferred_contact' => 'email', // email, chat, phone, ticket
            'support_tickets' => [
                ['id' => 1, 'subject' => 'Issue with trade execution', 'status' => 'resolved', 'date' => '2025-08-10', 'priority' => 'high', 'assigned_to' => 'Support Team', 'resolution_time' => '2 hours'],
                ['id' => 2, 'subject' => 'Question about fees', 'status' => 'open', 'date' => '2025-08-20', 'priority' => 'medium', 'assigned_to' => 'Billing Team', 'resolution_time' => ''],
                // More tickets
                ['id' => 3, 'subject' => 'API integration help', 'status' => 'in_progress', 'date' => '2025-08-15', 'priority' => 'low', 'assigned_to' => 'Tech Support', 'resolution_time' => ''],
                ['id' => 4, 'subject' => 'Feature request', 'status' => 'closed', 'date' => '2025-08-05', 'priority' => 'normal', 'assigned_to' => 'Product Team', 'resolution_time' => '1 day'],
                ['id' => 5, 'subject' => 'Bug report', 'status' => 'resolved', 'date' => '2025-07-25', 'priority' => 'critical', 'assigned_to' => 'Dev Team', 'resolution_time' => '30 minutes'],
                ['id' => 6, 'subject' => 'Account verification', 'status' => 'open', 'date' => '2025-08-22', 'priority' => 'high', 'assigned_to' => 'Compliance Team', 'resolution_time' => ''],
                ['id' => 7, 'subject' => 'Password reset', 'status' => 'resolved', 'date' => '2025-08-21', 'priority' => 'urgent', 'assigned_to' => 'Support Team', 'resolution_time' => '5 minutes'],
                ['id' => 8, 'subject' => 'Billing inquiry', 'status' => 'in_progress', 'date' => '2025-08-19', 'priority' => 'medium', 'assigned_to' => 'Billing Team', 'resolution_time' => ''],
                ['id' => 9, 'subject' => 'Security concern', 'status' => 'resolved', 'date' => '2025-08-18', 'priority' => 'critical', 'assigned_to' => 'Security Team', 'resolution_time' => '1 hour'],
                ['id' => 10, 'type' => 'feedback', 'subject' => 'User feedback', 'status' => 'acknowledged', 'date' => '2025-08-17', 'priority' => 'low', 'assigned_to' => 'Product Team', 'resolution_time' => ''],
            ],
            'chat_support' => true,
            'phone_support' => false,
            'support_language' => 'English',
            'escalation_threshold' => 3, // days
        ],
        'account' => [
            'export_data_format' => 'json', // json, csv, pdf, xml
            'export_include' => ['profile', 'transactions', 'settings', 'logs'],
            'delete_account_confirmation' => false,
            'delete_reason' => '',
            'data_backup_frequency' => 'weekly',
            'auto_backup' => true,
            'last_backup' => '2025-08-15',
        ],
    ];
}

// Handle form submissions for all sections
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = $_POST['section'] ?? '';
    // Mock update
    $successMessage = ucfirst($section) . ' settings updated successfully!';
}

$successMessage = $successMessage ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Customize your trading bot settings, profile, security, notifications, and more.">
    <title>Settings - Trading Bot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/theme/monokai.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/settings.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Trading Bot</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="accounts.php">Accounts</a></li>
                    <li class="nav-item"><a class="nav-link" href="transactions.php">Transactions</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="settings.php">Settings</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../bbs/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2 class="mb-4">Settings</h2>
        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $successMessage; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tabs for Sections -->
        <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">Profile</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">Security</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button" role="tab" aria-controls="notifications" aria-selected="false">Notifications</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="trading-tab" data-bs-toggle="tab" data-bs-target="#trading" type="button" role="tab" aria-controls="trading" aria-selected="false">Trading</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="appearance-tab" data-bs-toggle="tab" data-bs-target="#appearance" type="button" role="tab" aria-controls="appearance" aria-selected="false">Appearance</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="integrations-tab" data-bs-toggle="tab" data-bs-target="#integrations" type="button" role="tab" aria-controls="integrations" aria-selected="false">Integrations</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="privacy-tab" data-bs-toggle="tab" data-bs-target="#privacy" type="button" role="tab" aria-controls="privacy" aria-selected="false">Privacy</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="billing-tab" data-bs-toggle="tab" data-bs-target="#billing" type="button" role="tab" aria-controls="billing" aria-selected="false">Billing</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced" type="button" role="tab" aria-controls="advanced" aria-selected="false">Advanced</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="support-tab" data-bs-toggle="tab" data-bs-target="#support" type="button" role="tab" aria-controls="support" aria-selected="false">Support</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab" aria-controls="account" aria-selected="false">Account</button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Profile Section -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Profile Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="section" value="profile">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo $userSettings['profile']['username']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $userSettings['profile']['email']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo $userSettings['profile']['full_name']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="bio" class="form-label">Bio</label>
                                    <textarea class="form-control" id="bio" name="bio" rows="3"><?php echo $userSettings['profile']['bio']; ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="profile_picture" class="form-label">Profile Picture</label>
                                    <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                                    <img src="<?php echo $userSettings['profile']['profile_picture']; ?>" alt="Profile Picture" class="img-thumbnail mt-2" width="150">
                                </div>
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?php echo $userSettings['profile']['date_of_birth']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select" id="gender" name="gender">
                                        <option value="male" <?php echo $userSettings['profile']['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="female" <?php echo $userSettings['profile']['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="other" <?php echo $userSettings['profile']['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                                        <option value="prefer_not_to_say">Prefer not to say</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone_number" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone_number" name="phone_number" value="<?php echo $userSettings['profile']['phone_number']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" value="<?php echo $userSettings['profile']['address']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city" value="<?php echo $userSettings['profile']['city']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="state" class="form-label">State</label>
                                    <input type="text" class="form-control" id="state" name="state" value="<?php echo $userSettings['profile']['state']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="zip_code" class="form-label">Zip Code</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo $userSettings['profile']['zip_code']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="country" class="form-label">Country</label>
                                    <select class="form-select" id="country" name="country">
                                        <option value="USA" <?php echo $userSettings['profile']['country'] === 'USA' ? 'selected' : ''; ?>>USA</option>
                                        <option value="Canada">Canada</option>
                                        <option value="UK">UK</option>
                                        <option value="Germany">Germany</option>
                                        <option value="France">France</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Korea">Korea</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="India">India</option>
                                        <option value="China">China</option>
                                        <option value="Russia">Russia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Finland">Finland</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="UAE">UAE</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Iran">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Tanzania">Tanzania</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Chile">Chile</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Vietnam">Vietnam</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Laos">Laos</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Taiwan">Taiwan</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Macau">Macau</option>
                                        <option value="North Korea">North Korea</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Micronesia">Micronesia</option>
                                        <option value="Marshall Islands">Marshall Islands</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Panama">Panama</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Vatican City">Vatican City</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Albania">Albania</option>
                                        <option value="North Macedonia">North Macedonia</option>
                                        <option value="Kosovo">Kosovo</option>
                                        <option value="Moldova">Moldova</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Syria">Syria</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Libya">Libya</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Ivory Coast">Ivory Coast</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Guinea-Bissau">Guinea-Bissau</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Democratic Republic of Congo">Democratic Republic of Congo</option>
                                        <option value="Central African Republic">Central African Republic</option>
                                        <option value="South Sudan">South Sudan</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Seychelles">Seychelles</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="language" class="form-label">Language</label>
                                    <select class="form-select" id="language" name="language">
                                        <option value="English" <?php echo $userSettings['profile']['language'] === 'English' ? 'selected' : ''; ?>>English</option>
                                        <option value="Korean" >Korean</option>
                                        <option value="Spanish">Spanish</option>
                                        <option value="French">French</option>
                                        <option value="German">German</option>
                                        <option value="Chinese">Chinese</option>
                                        <option value="Japanese">Japanese</option>
                                        <option value="Russian">Russian</option>
                                        <option value="Arabic">Arabic</option>
                                        <option value="Hindi">Hindi</option>
                                        <option value="Portuguese">Portuguese</option>
                                        <option value="Italian">Italian</option>
                                        <option value="Dutch">Dutch</option>
                                        <option value="Swedish">Swedish</option>
                                        <option value="Norwegian">Norwegian</option>
                                        <option value="Danish">Danish</option>
                                        <option value="Finnish">Finnish</option>
                                        <option value="Polish">Polish</option>
                                        <option value="Turkish">Turkish</option>
                                        <option value="Greek">Greek</option>
                                        <option value="Hebrew">Hebrew</option>
                                        <option value="Thai">Thai</option>
                                        <option value="Vietnamese">Vietnamese</option>
                                        <option value="Indonesian">Indonesian</option>
                                        <option value="Malay">Malay</option>
                                        <option value="Filipino">Filipino</option>
                                        <option value="Swahili">Swahili</option>
                                        <option value="Zulu">Zulu</option>
                                        <option value="Afrikaans">Afrikaans</option>
                                        <option value="Ukrainian">Ukrainian</option>
                                        <option value="Czech">Czech</option>
                                        <option value="Hungarian">Hungarian</option>
                                        <option value="Romanian">Romanian</option>
                                        <option value="Bulgarian">Bulgarian</option>
                                        <option value="Croatian">Croatian</option>
                                        <option value="Serbian">Serbian</option>
                                        <option value="Slovak">Slovak</option>
                                        <option value="Slovenian">Slovenian</option>
                                        <option value="Lithuanian">Lithuanian</option>
                                        <option value="Latvian">Latvian</option>
                                        <option value="Estonian">Estonian</option>
                                        <option value="Icelandic">Icelandic</option>
                                        <option value="Irish">Irish</option>
                                        <option value="Welsh">Welsh</option>
                                        <option value="Basque">Basque</option>
                                        <option value="Catalan">Catalan</option>
                                        <option value="Galician">Galician</option>
                                        <option value="Scottish Gaelic">Scottish Gaelic</option>
                                        <option value="Breton">Breton</option>
                                        <option value="Cornish">Cornish</option>
                                        <option value="Manx">Manx</option>
                                        <option value="Luxembourgish">Luxembourgish</option>
                                        <option value="Faroese">Faroese</option>
                                        <option value="Greenlandic">Greenlandic</option>
                                        <option value="Sami">Sami</option>
                                        <option value="Albanian">Albanian</option>
                                        <option value="Bosnian">Bosnian</option>
                                        <option value="Macedonian">Macedonian</option>
                                        <option value="Montenegrin">Montenegrin</option>
                                        <option value="Georgian">Georgian</option>
                                        <option value="Armenian">Armenian</option>
                                        <option value="Azerbaijani">Azerbaijani</option>
                                        <option value="Kazakh">Kazakh</option>
                                        <option value="Uzbek">Uzbek</option>
                                        <option value="Turkmen">Turkmen</option>
                                        <option value="Kyrgyz">Kyrgyz</option>
                                        <option value="Tajik">Tajik</option>
                                        <option value="Pashto">Pashto</option>
                                        <option value="Dari">Dari</option>
                                        <option value="Kurdish">Kurdish</option>
                                        <option value="Persian">Persian</option>
                                        <option value="Urdu">Urdu</option>
                                        <option value="Bengali">Bengali</option>
                                        <option value="Tamil">Tamil</option>
                                        <option value="Telugu">Telugu</option>
                                        <option value="Marathi">Marathi</option>
                                        <option value="Gujarati">Gujarati</option>
                                        <option value="Punjabi">Punjabi</option>
                                        <option value="Kannada">Kannada</option>
                                        <option value="Malayalam">Malayalam</option>
                                        <option value="Sinhala">Sinhala</option>
                                        <option value="Nepali">Nepali</option>
                                        <option value="Burmese">Burmese</option>
                                        <option value="Khmer">Khmer</option>
                                        <option value="Lao">Lao</option>
                                        <option value="Mongolian">Mongolian</option>
                                        <option value="Tibetan">Tibetan</option>
                                        <option value="Dzongkha">Dzongkha</option>
                                        <option value="Divehi">Divehi</option>
                                        <option value="Amharic">Amharic</option>
                                        <option value="Tigrinya">Tigrinya</option>
                                        <option value="Somali">Somali</option>
                                        <option value="Arabic (Egypt)">Arabic (Egypt)</option>
                                        <option value="Arabic (Saudi Arabia)">Arabic (Saudi Arabia)</option>
                                        <option value="Hebrew">Hebrew</option>
                                        <option value="Yiddish">Yiddish</option>
                                        <option value="Berber">Berber</option>
                                        <option value="Hausa">Hausa</option>
                                        <option value="Yoruba">Yoruba</option>
                                        <option value="Igbo">Igbo</option>
                                        <option value="Swahili">Swahili</option>
                                        <option value="Afrikaans">Afrikaans</option>
                                        <option value="Zulu">Zulu</option>
                                        <option value="Xhosa">Xhosa</option>
                                        <option value="Sesotho">Sesotho</option>
                                        <option value="Tswana">Tswana</option>
                                        <option value="Portuguese (Brazil)">Portuguese (Brazil)</option>
                                        <option value="Spanish (Mexico)">Spanish (Mexico)</option>
                                        <option value="Quechua">Quechua</option>
                                        <option value="Aymara">Aymara</option>
                                        <option value="Guarani">Guarani</option>
                                        <option value="Maori">Maori</option>
                                        <option value="Samoan">Samoan</option>
                                        <option value="Tongan">Tongan</option>
                                        <option value="Fijian">Fijian</option>
                                        <option value="Tahitian">Tahitian</option>
                                        <option value="Hawaiian">Hawaiian</option>
                                        <option value="Chamorro">Chamorro</option>
                                        <option value="Palauan">Palauan</option>
                                        <option value="Marshallese">Marshallese</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Nauruan">Nauruan</option>
                                        <option value="Tuvaluan">Tuvaluan</option>
                                        <option value="Tok Pisin">Tok Pisin</option>
                                        <option value="Bislama">Bislama</option>
                                        <option value="Pijin">Pijin</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="timezone" class="form-label">Timezone</label>
                                    <select class="form-select" id="timezone" name="timezone">
                                        <option value="UTC" <?php echo $userSettings['profile']['timezone'] === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                        <option value="America/New_York">America/New_York (EST)</option>
                                        <option value="America/Los_Angeles">America/Los_Angeles (PST)</option>
                                        <option value="Europe/London">Europe/London (GMT)</option>
                                        <option value="Asia/Tokyo">Asia/Tokyo (JST)</option>
                                        <option value="Asia/Seoul">Asia/Seoul (KST)</option>
                                        <option value="Australia/Sydney">Australia/Sydney (AEST)</option>
                                        <option value="Europe/Berlin">Europe/Berlin (CET)</option>
                                        <option value="Europe/Paris">Europe/Paris (CET)</option>
                                        <option value="Asia/Shanghai">Asia/Shanghai (CST)</option>
                                        <option value="America/Chicago">America/Chicago (CST)</option>
                                        <option value="America/Toronto">America/Toronto (EST)</option>
                                        <option value="America/Sao_Paulo">America/Sao_Paulo (BRT)</option>
                                        <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                                        <option value="Europe/Moscow">Europe/Moscow (MSK)</option>
                                        <option value="Africa/Johannesburg">Africa/Johannesburg (SAST)</option>
                                        <option value="America/Mexico_City">America/Mexico_City (CST)</option>
                                        <option value="Europe/Madrid">Europe/Madrid (CET)</option>
                                        <option value="Europe/Rome">Europe/Rome (CET)</option>
                                        <option value="Europe/Amsterdam">Europe/Amsterdam (CET)</option>
                                        <option value="Europe/Stockholm">Europe/Stockholm (CET)</option>
                                        <option value="Europe/Oslo">Europe/Oslo (CET)</option>
                                        <option value="Europe/Copenhagen">Europe/Copenhagen (CET)</option>
                                        <option value="Europe/Helsinki">Europe/Helsinki (EET)</option>
                                        <option value="Europe/Zurich">Europe/Zurich (CET)</option>
                                        <option value="Europe/Vienna">Europe/Vienna (CET)</option>
                                        <option value="Europe/Brussels">Europe/Brussels (CET)</option>
                                        <option value="Europe/Lisbon">Europe/Lisbon (WET)</option>
                                        <option value="Europe/Athens">Europe/Athens (EET)</option>
                                        <option value="Europe/Istanbul">Europe/Istanbul (TRT)</option>
                                        <option value="Europe/Warsaw">Europe/Warsaw (CET)</option>
                                        <option value="Europe/Prague">Europe/Prague (CET)</option>
                                        <option value="Europe/Budapest">Europe/Budapest (CET)</option>
                                        <option value="Europe/Bucharest">Europe/Bucharest (EET)</option>
                                        <option value="Europe/Sofia">Europe/Sofia (EET)</option>
                                        <option value="Europe/Kiev">Europe/Kiev (EET)</option>
                                        <option value="Europe/Minsk">Europe/Minsk (MSK)</option>
                                        <option value="Asia/Almaty">Asia/Almaty (ALMT)</option>
                                        <option value="Asia/Tashkent">Asia/Tashkent (UZT)</option>
                                        <option value="Asia/Riyadh">Asia/Riyadh (AST)</option>
                                        <option value="Asia/Dubai">Asia/Dubai (GST)</option>
                                        <option value="Asia/Qatar">Asia/Qatar (AST)</option>
                                        <option value="Asia/Kuwait">Asia/Kuwait (AST)</option>
                                        <option value="Asia/Muscat">Asia/Muscat (GST)</option>
                                        <option value="Asia/Bahrain">Asia/Bahrain (AST)</option>
                                        <option value="Asia/Tehran">Asia/Tehran (IRST)</option>
                                        <option value="Asia/Baghdad">Asia/Baghdad (AST)</option>
                                        <option value="Asia/Jerusalem">Asia/Jerusalem (IST)</option>
                                        <option value="Asia/Amman">Asia/Amman (EET)</option>
                                        <option value="Asia/Beirut">Asia/Beirut (EET)</option>
                                        <option value="Africa/Cairo">Africa/Cairo (EET)</option>
                                        <option value="Africa/Casablanca">Africa/Casablanca (WET)</option>
                                        <option value="Africa/Algiers">Africa/Algiers (CET)</option>
                                        <option value="Africa/Tunis">Africa/Tunis (CET)</option>
                                        <option value="Africa/Lagos">Africa/Lagos (WAT)</option>
                                        <option value="Africa/Nairobi">Africa/Nairobi (EAT)</option>
                                        <option value="Africa/Addis_Ababa">Africa/Addis_Ababa (EAT)</option>
                                        <option value="Africa/Accra">Africa/Accra (GMT)</option>
                                        <option value="Africa/Dar_es_Salaam">Africa/Dar_es_Salaam (EAT)</option>
                                        <option value="Africa/Kampala">Africa/Kampala (EAT)</option>
                                        <option value="America/Buenos_Aires">America/Buenos_Aires (ART)</option>
                                        <option value="America/Santiago">America/Santiago (CLT)</option>
                                        <option value="America/Bogota">America/Bogota (COT)</option>
                                        <option value="America/Lima">America/Lima (PET)</option>
                                        <option value="America/Caracas">America/Caracas (VET)</option>
                                        <option value="Pacific/Auckland">Pacific/Auckland (NZST)</option>
                                        <option value="Asia/Singapore">Asia/Singapore (SGT)</option>
                                        <option value="Asia/Kuala_Lumpur">Asia/Kuala_Lumpur (MYT)</option>
                                        <option value="Asia/Jakarta">Asia/Jakarta (WIB)</option>
                                        <option value="Asia/Bangkok">Asia/Bangkok (ICT)</option>
                                        <option value="Asia/Ho_Chi_Minh">Asia/Ho_Chi_Minh (ICT)</option>
                                        <option value="Asia/Manila">Asia/Manila (PHT)</option>
                                        <option value="Asia/Karachi">Asia/Karachi (PKT)</option>
                                        <option value="Asia/Dhaka">Asia/Dhaka (BDT)</option>
                                        <option value="Asia/Colombo">Asia/Colombo (IST)</option>
                                        <option value="Asia/Kathmandu">Asia/Kathmandu (NPT)</option>
                                        <option value="Asia/Thimphu">Asia/Thimphu (BTT)</option>
                                        <option value="Indian/Maldives">Indian/Maldives (MVT)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="website" class="form-label">Website</label>
                                    <input type="url" class="form-control" id="website" name="website" value="<?php echo $userSettings['profile']['website']; ?>">
                                </div>
                                <div class="col-12">
                                    <h6>Social Links</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="twitter" class="form-label">Twitter</label>
                                            <input type="text" class="form-control" id="twitter" name="social_links[twitter]" value="<?php echo $userSettings['profile']['social_links']['twitter']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="linkedin" class="form-label">LinkedIn</label>
                                            <input type="text" class="form-control" id="linkedin" name="social_links[linkedin]" value="<?php echo $userSettings['profile']['social_links']['linkedin']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="github" class="form-label">GitHub</label>
                                            <input type="text" class="form-control" id="github" name="social_links[github]" value="<?php echo $userSettings['profile']['social_links']['github']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="facebook" class="form-label">Facebook</label>
                                            <input type="text" class="form-control" id="facebook" name="social_links[facebook]" value="<?php echo $userSettings['profile']['social_links']['facebook']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="instagram" class="form-label">Instagram</label>
                                            <input type="text" class="form-control" id="instagram" name="social_links[instagram]" value="<?php echo $userSettings['profile']['social_links']['instagram']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="telegram" class="form-label">Telegram</label>
                                            <input type="text" class="form-control" id="telegram" name="social_links[telegram]" value="<?php echo $userSettings['profile']['social_links']['telegram']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="discord" class="form-label">Discord</label>
                                            <input type="text" class="form-control" id="discord" name="social_links[discord]" value="<?php echo $userSettings['profile']['social_links']['discord']; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label">Occupation</label>
                                    <input type="text" class="form-control" id="occupation" name="occupation" value="<?php echo $userSettings['profile']['occupation']; ?>">
                                </div>
                                <div class="col-12">
                                    <label for="interests" class="form-label">Interests (comma separated)</label>
                                    <input type="text" class="form-control" id="interests" name="interests" value="<?php echo implode(', ', $userSettings['profile']['interests']); ?>">
                                </div>
                                <div class="col-12">
                                    <label for="favorite_quote" class="form-label">Favorite Quote</label>
                                    <textarea class="form-control" id="favorite_quote" name="favorite_quote" rows="2"><?php echo $userSettings['profile']['favorite_quote']; ?></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3 w-100">Save Profile</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Security Section -->
            <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Security Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="security">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Two-Factor Authentication</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="two_factor_enabled" name="two_factor_enabled" <?php echo $userSettings['security']['two_factor_enabled'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="two_factor_enabled">Enable 2FA</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="two_factor_method" class="form-label">2FA Method</label>
                                    <select class="form-select" id="two_factor_method" name="two_factor_method">
                                        <option value="app" <?php echo $userSettings['security']['two_factor_method'] === 'app' ? 'selected' : ''; ?>>Authenticator App</option>
                                        <option value="sms" <?php echo $userSettings['security']['two_factor_method'] === 'sms' ? 'selected' : ''; ?>>SMS</option>
                                        <option value="email" <?php echo $userSettings['security']['two_factor_method'] === 'email' ? 'selected' : ''; ?>>Email</option>
                                        <option value="hardware">Hardware Key</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="new_password" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                </div>
                                <div class="col-md-6">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                </div>
                                <div class="col-md-6">
                                    <label for="session_timeout" class="form-label">Session Timeout (minutes)</label>
                                    <input type="number" class="form-control" id="session_timeout" name="session_timeout" value="<?php echo $userSettings['security']['session_timeout']; ?>" min="5" max="1440">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="require_email_verification" name="require_email_verification" <?php echo $userSettings['security']['require_email_verification'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="require_email_verification">Require Email Verification for Changes</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="biometric_login" name="biometric_login" <?php echo $userSettings['security']['biometric_login'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="biometric_login">Enable Biometric Login</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="hardware_key" name="hardware_key" <?php echo $userSettings['security']['hardware_key'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="hardware_key">Use Hardware Security Key</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">IP Whitelist (comma separated)</label>
                                    <input type="text" class="form-control" name="ip_whitelist" value="<?php echo implode(', ', $userSettings['security']['ip_whitelist']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="auto_logout_after_inactivity" name="auto_logout_after_inactivity" <?php echo $userSettings['security']['auto_logout_after_inactivity'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="auto_logout_after_inactivity">Auto Logout After Inactivity</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_on_login" name="email_on_login" <?php echo $userSettings['security']['email_on_login'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_on_login">Email on New Login</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="block_suspicious_ips" name="block_suspicious_ips" <?php echo $userSettings['security']['block_suspicious_ips'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="block_suspicious_ips">Block Suspicious IPs</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="vpn_detection" name="vpn_detection" <?php echo $userSettings['security']['vpn_detection'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="vpn_detection">Detect VPN Usage</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tor_block" name="tor_block" <?php echo $userSettings['security']['tor_block'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="tor_block">Block TOR Networks</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="proxy_block" name="proxy_block" <?php echo $userSettings['security']['proxy_block'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="proxy_block">Block Proxies</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="recovery_email" class="form-label">Recovery Email</label>
                                    <input type="email" class="form-control" id="recovery_email" name="recovery_email" value="<?php echo $userSettings['security']['recovery_email']; ?>">
                                </div>
                                <div class="col-12">
                                    <label for="anti_phishing_code" class="form-label">Anti-Phishing Code</label>
                                    <input type="text" class="form-control" id="anti_phishing_code" name="anti_phishing_code" value="<?php echo $userSettings['security']['anti_phishing_code']; ?>">
                                </div>
                                <div class="col-12">
                                    <h6>Login History</h6>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>IP</th>
                                                    <th>Device</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($userSettings['security']['login_history'] as $login): ?>
                                                    <tr>
                                                        <td><?php echo $login['date']; ?></td>
                                                        <td><?php echo $login['ip']; ?></td>
                                                        <td><?php echo $login['device']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger mt-3 w-100">Save Security</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Notifications Section -->
            <div class="tab-pane fade" id="notifications" role="tabpanel" aria-labelledby="notifications-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Notification Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="notifications">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_trade_alerts" name="email_trade_alerts" <?php echo $userSettings['notifications']['email_trade_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_trade_alerts">Email Trade Alerts</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_balance_changes" name="email_balance_changes" <?php echo $userSettings['notifications']['email_balance_changes'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_balance_changes">Email Balance Changes</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_security_alerts" name="email_security_alerts" <?php echo $userSettings['notifications']['email_security_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_security_alerts">Email Security Alerts</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_newsletter" name="email_newsletter" <?php echo $userSettings['notifications']['email_newsletter'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_newsletter">Email Newsletter</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="push_notifications" name="push_notifications" <?php echo $userSettings['notifications']['push_notifications'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="push_notifications">Push Notifications</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="sms_alerts" name="sms_alerts" <?php echo $userSettings['notifications']['sms_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="sms_alerts">SMS Alerts</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="notification_sound" class="form-label">Notification Sound</label>
                                    <select class="form-select" id="notification_sound" name="notification_sound">
                                        <option value="default" <?php echo $userSettings['notifications']['notification_sound'] === 'default' ? 'selected' : ''; ?>>Default</option>
                                        <option value="chime" >Chime</option>
                                        <option value="bell">Bell</option>
                                        <option value="alert">Alert</option>
                                        <option value="ping">Ping</option>
                                        <option value="notify">Notify</option>
                                        <option value="beep">Beep</option>
                                        <option value="ring">Ring</option>
                                        <option value="tone">Tone</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="notification_volume" class="form-label">Notification Volume</label>
                                    <input type="range" class="form-range" id="notification_volume" name="notification_volume" min="0" max="100" value="<?php echo $userSettings['notifications']['notification_volume']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="daily_summary_email" name="daily_summary_email" <?php echo $userSettings['notifications']['daily_summary_email'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="daily_summary_email">Daily Summary Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="weekly_report" name="weekly_report" <?php echo $userSettings['notifications']['weekly_report'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="weekly_report">Weekly Performance Report</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="arbitrage_opportunity_alerts" name="arbitrage_opportunity_alerts" <?php echo $userSettings['notifications']['arbitrage_opportunity_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="arbitrage_opportunity_alerts">Arbitrage Opportunity Alerts</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <h6>Price Threshold Alerts</h6>
                                    <div class="row g-3">
                                        <?php foreach ($userSettings['notifications']['price_threshold_alerts'] as $asset => $thresholds): ?>
                                            <div class="col-md-4">
                                                <label class="form-label"><?php echo $asset; ?> Above</label>
                                                <input type="number" class="form-control" name="price_threshold_alerts[<?php echo $asset; ?>][above]" value="<?php echo $thresholds['above']; ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label"><?php echo $asset; ?> Below</label>
                                                <input type="number" class="form-control" name="price_threshold_alerts[<?php echo $asset; ?>][below]" value="<?php echo $thresholds['below']; ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="volume_alerts" name="volume_alerts" <?php echo $userSettings['notifications']['volume_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="volume_alerts">Volume Change Alerts</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="news_alerts" name="news_alerts" <?php echo $userSettings['notifications']['news_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="news_alerts">Crypto News Alerts</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="custom_alerts" class="form-label">Custom Alerts (comma separated)</label>
                                    <input type="text" class="form-control" id="custom_alerts" name="custom_alerts" value="<?php echo implode(', ', $userSettings['notifications']['custom_alerts']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="notification_frequency" class="form-label">Notification Frequency</label>
                                    <select class="form-select" id="notification_frequency" name="notification_frequency">
                                        <option value="immediate" <?php echo $userSettings['notifications']['notification_frequency'] === 'immediate' ? 'selected' : ''; ?>>Immediate</option>
                                        <option value="hourly">Hourly Digest</option>
                                        <option value="daily">Daily Digest</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Quiet Hours</label>
                                    <div class="d-flex">
                                        <input type="time" class="form-control me-2" name="quiet_hours[start]" value="<?php echo $userSettings['notifications']['quiet_hours']['start']; ?>">
                                        <input type="time" class="form-control" name="quiet_hours[end]" value="<?php echo $userSettings['notifications']['quiet_hours']['end']; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="do_not_disturb" name="do_not_disturb" <?php echo $userSettings['notifications']['do_not_disturb'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="do_not_disturb">Do Not Disturb Mode</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-info mt-3 w-100">Save Notifications</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Trading Section -->
            <div class="tab-pane fade" id="trading" role="tabpanel" aria-labelledby="trading-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Trading Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="trading">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="default_exchange" class="form-label">Default Exchange</label>
                                    <select class="form-select" id="default_exchange" name="default_exchange">
                                        <option value="Binance" <?php echo $userSettings['trading']['default_exchange'] === 'Binance' ? 'selected' : ''; ?>>Binance</option>
                                        <option value="Upbit" >Upbit</option>
                                        <option value="Binance Futures">Binance Futures</option>
                                        <option value="Upbit Spot">Upbit Spot</option>
                                        <option value="Binance US">Binance US</option>
                                        <option value="Coinbase">Coinbase</option>
                                        <option value="Kraken">Kraken</option>
                                        <option value="Gemini">Gemini</option>
                                        <option value="Bitfinex">Bitfinex</option>
                                        <option value="Huobi">Huobi</option>
                                        <option value="OKX">OKX</option>
                                        <option value="Bybit">Bybit</option>
                                        <option value="Gate.io">Gate.io</option>
                                        <option value="Kucoin">Kucoin</option>
                                        <option value="Bitstamp">Bitstamp</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="risk_level" class="form-label">Risk Level</label>
                                    <select class="form-select" id="risk_level" name="risk_level">
                                        <option value="low" <?php echo $userSettings['trading']['risk_level'] === 'low' ? 'selected' : ''; ?>>Low</option>
                                        <option value="medium" <?php echo $userSettings['trading']['risk_level'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                        <option value="high" <?php echo $userSettings['trading']['risk_level'] === 'high' ? 'selected' : ''; ?>>High</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="max_trade_amount" class="form-label">Max Trade Amount (USDT)</label>
                                    <input type="number" class="form-control" id="max_trade_amount" name="max_trade_amount" value="<?php echo $userSettings['trading']['max_trade_amount']; ?>" min="10">
                                </div>
                                <div class="col-md-6">
                                    <label for="arbitrage_threshold" class="form-label">Arbitrage Threshold (%)</label>
                                    <input type="number" class="form-control" id="arbitrage_threshold" name="arbitrage_threshold" value="<?php echo $userSettings['trading']['arbitrage_threshold']; ?>" step="0.1" min="0.1">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="auto_execute_trades" name="auto_execute_trades" <?php echo $userSettings['trading']['auto_execute_trades'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="auto_execute_trades">Auto Execute Trades</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label for="preferred_pairs" class="form-label">Preferred Pairs (comma separated)</label>
                                    <input type="text" class="form-control" id="preferred_pairs" name="preferred_pairs" value="<?php echo implode(', ', $userSettings['trading']['preferred_pairs']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="stop_loss_percentage" class="form-label">Stop Loss (%)</label>
                                    <input type="number" class="form-control" id="stop_loss_percentage" name="stop_loss_percentage" value="<?php echo $userSettings['trading']['stop_loss_percentage']; ?>" step="0.1" min="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="take_profit_percentage" class="form-label">Take Profit (%)</label>
                                    <input type="number" class="form-control" id="take_profit_percentage" name="take_profit_percentage" value="<?php echo $userSettings['trading']['take_profit_percentage']; ?>" step="0.1" min="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="trading_mode" class="form-label">Trading Mode</label>
                                    <select class="form-select" id="trading_mode" name="trading_mode">
                                        <option value="spot" <?php echo $userSettings['trading']['trading_mode'] === 'spot' ? 'selected' : ''; ?>>Spot</option>
                                        <option value="futures" <?php echo $userSettings['trading']['trading_mode'] === 'futures' ? 'selected' : ''; ?>>Futures</option>
                                        <option value="margin">Margin</option>
                                        <option value="options">Options</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="leverage" class="form-label">Leverage (for Futures/Margin)</label>
                                    <input type="number" class="form-control" id="leverage" name="leverage" value="<?php echo $userSettings['trading']['leverage']; ?>" min="1" max="125">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="custom_logic_enabled" name="custom_logic_enabled" <?php echo $userSettings['trading']['custom_logic_enabled'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="custom_logic_enabled">Enable Custom Logic</label>
                                    </div>
                                </div>
                                <div class="col-12" id="customLogicCode" style="<?php echo $userSettings['trading']['custom_logic_enabled'] ? '' : 'display:none;'; ?>">
                                    <label for="custom_logic_code" class="form-label">Custom Trading Logic (Python with CCXT)</label>
                                    <textarea class="form-control" id="custom_logic_code" name="custom_logic_code" rows="10"><?php echo $userSettings['trading']['custom_logic_code']; ?></textarea>
                                </div>
                                <div class="col-12">
                                    <h6>Backtest Results</h6>
                                    <ul class="list-group">
                                        <li class="list-group-item">Wins: <?php echo $userSettings['trading']['backtest_results']['wins']; ?></li>
                                        <li class="list-group-item">Losses: <?php echo $userSettings['trading']['backtest_results']['losses']; ?></li>
                                        <li class="list-group-item">Profit: $<?php echo $userSettings['trading']['backtest_results']['profit']; ?></li>
                                        <li class="list-group-item">Sharpe Ratio: <?php echo $userSettings['trading']['backtest_results']['sharpe_ratio']; ?></li>
                                        <li class="list-group-item">Max Drawdown: <?php echo $userSettings['trading']['backtest_results']['max_drawdown']; ?>%</li>
                                        <li class="list-group-item">Total Trades: <?php echo $userSettings['trading']['backtest_results']['trades']; ?></li>
                                        <li class="list-group-item">Win Rate: <?php echo $userSettings['trading']['backtest_results']['win_rate']; ?>%</li>
                                    </ul>
                                    <button type="button" class="btn btn-secondary mt-3" id="runBacktest">Run Backtest</button>
                                </div>
                                <div class="col-md-6">
                                    <label for="position_sizing" class="form-label">Position Sizing</label>
                                    <select class="form-select" id="position_sizing" name="position_sizing">
                                        <option value="fixed" <?php echo $userSettings['trading']['position_sizing'] === 'fixed' ? 'selected' : ''; ?>>Fixed Amount</option>
                                        <option value="percentage" <?php echo $userSettings['trading']['position_sizing'] === 'percentage' ? 'selected' : ''; ?>>Percentage of Capital</option>
                                        <option value="kelly">Kelly Criterion</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="position_size" class="form-label">Position Size (%)</label>
                                    <input type="number" class="form-control" id="position_size" name="position_size" value="<?php echo $userSettings['trading']['position_size']; ?>" step="0.1" min="0.1" max="100">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="trailing_stop" name="trailing_stop" <?php echo $userSettings['trading']['trailing_stop'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="trailing_stop">Trailing Stop</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="trailing_stop_percentage" class="form-label">Trailing Stop (%)</label>
                                    <input type="number" class="form-control" id="trailing_stop_percentage" name="trailing_stop_percentage" value="<?php echo $userSettings['trading']['trailing_stop_percentage']; ?>" step="0.1" min="0">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="dca_enabled" name="dca_enabled" <?php echo $userSettings['trading']['dca_enabled'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="dca_enabled">Dollar Cost Averaging</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="dca_intervals" class="form-label">DCA Intervals (comma separated)</label>
                                    <input type="text" class="form-control" id="dca_intervals" name="dca_intervals" value="<?php echo implode(', ', $userSettings['trading']['dca_intervals']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="grid_trading" name="grid_trading" <?php echo $userSettings['trading']['grid_trading'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="grid_trading">Grid Trading</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="grid_levels" class="form-label">Grid Levels</label>
                                    <input type="number" class="form-control" id="grid_levels" name="grid_levels" value="<?php echo $userSettings['trading']['grid_levels']; ?>" min="2">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="martingale" name="martingale" <?php echo $userSettings['trading']['martingale'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="martingale">Martingale Strategy</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="martingale_multiplier" class="form-label">Martingale Multiplier</label>
                                    <input type="number" class="form-control" id="martingale_multiplier" name="martingale_multiplier" value="<?php echo $userSettings['trading']['martingale_multiplier']; ?>" step="0.1" min="1.1">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="hedging" name="hedging" <?php echo $userSettings['trading']['hedging'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="hedging">Hedging</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="iceberg_orders" name="iceberg_orders" <?php echo $userSettings['trading']['iceberg_orders'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="iceberg_orders">Iceberg Orders</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="twap" name="twap" <?php echo $userSettings['trading']['twap'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="twap">TWAP (Time Weighted Average Price)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="vwap" name="vwap" <?php echo $userSettings['trading']['vwap'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="vwap">VWAP (Volume Weighted Average Price)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="slippage_tolerance" class="form-label">Slippage Tolerance (%)</label>
                                    <input type="number" class="form-control" id="slippage_tolerance" name="slippage_tolerance" value="<?php echo $userSettings['trading']['slippage_tolerance']; ?>" step="0.1" min="0">
                                </div>
                                <div class="col-md-6">
                                    <label for="gas_fee_limit" class="form-label">Gas Fee Limit (gwei for ETH)</label>
                                    <input type="number" class="form-control" id="gas_fee_limit" name="gas_fee_limit" value="<?php echo $userSettings['trading']['gas_fee_limit']; ?>" min="1">
                                </div>
                                <div class="col-md-6">
                                    <label for="priority_fee" class="form-label">Priority Fee (gwei)</label>
                                    <input type="number" class="form-control" id="priority_fee" name="priority_fee" value="<?php echo $userSettings['trading']['priority_fee']; ?>" min="0">
                                </div>
                                <div class="col-12">
                                    <label for="oracle_sources" class="form-label">Oracle Sources (comma separated)</label>
                                    <input type="text" class="form-control" id="oracle_sources" name="oracle_sources" value="<?php echo implode(', ', $userSettings['trading']['oracle_sources']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="ai_trading_assistant" name="ai_trading_assistant" <?php echo $userSettings['trading']['ai_trading_assistant'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="ai_trading_assistant">AI Trading Assistant</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="sentiment_analysis" name="sentiment_analysis" <?php echo $userSettings['trading']['sentiment_analysis'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="sentiment_analysis">Sentiment Analysis</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="news_impact_filter" name="news_impact_filter" <?php echo $userSettings['trading']['news_impact_filter'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="news_impact_filter">News Impact Filter</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="social_media_signals" name="social_media_signals" <?php echo $userSettings['trading']['social_media_signals'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="social_media_signals">Social Media Signals</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="on_chain_analysis" name="on_chain_analysis" <?php echo $userSettings['trading']['on_chain_analysis'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="on_chain_analysis">On-Chain Analysis</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="whale_alerts" name="whale_alerts" <?php echo $userSettings['trading']['whale_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="whale_alerts">Whale Alerts</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning mt-3 w-100">Save Trading</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Appearance Section -->
            <div class="tab-pane fade" id="appearance" role="tabpanel" aria-labelledby="appearance-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Appearance Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="appearance">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="theme" class="form-label">Theme</label>
                                    <select class="form-select" id="theme" name="theme">
                                        <option value="light" <?php echo $userSettings['appearance']['theme'] === 'light' ? 'selected' : ''; ?>>Light</option>
                                        <option value="dark" <?php echo $userSettings['appearance']['theme'] === 'dark' ? 'selected' : ''; ?>>Dark</option>
                                        <option value="auto">Auto (System)</option>
                                        <option value="high_contrast">High Contrast</option>
                                        <option value="colorblind">Colorblind Friendly</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="font_size" class="form-label">Font Size</label>
                                    <select class="form-select" id="font_size" name="font_size">
                                        <option value="small" <?php echo $userSettings['appearance']['font_size'] === 'small' ? 'selected' : ''; ?>>Small</option>
                                        <option value="medium" <?php echo $userSettings['appearance']['font_size'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                                        <option value="large">Large</option>
                                        <option value="extra_large">Extra Large</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="color_scheme" class="form-label">Color Scheme</label>
                                    <select class="form-select" id="color_scheme" name="color_scheme">
                                        <option value="blue" <?php echo $userSettings['appearance']['color_scheme'] === 'blue' ? 'selected' : ''; ?>>Blue</option>
                                        <option value="green">Green</option>
                                        <option value="red">Red</option>
                                        <option value="purple">Purple</option>
                                        <option value="orange">Orange</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                                <div class="col-12" id="customColors" style="<?php echo $userSettings['appearance']['color_scheme'] === 'custom' ? '' : 'display:none;'; ?>">
                                    <h6>Custom Colors</h6>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="custom_primary" class="form-label">Primary</label>
                                            <input type="color" class="form-control form-control-color" id="custom_primary" name="custom_colors[primary]" value="<?php echo $userSettings['appearance']['custom_colors']['primary']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="custom_secondary" class="form-label">Secondary</label>
                                            <input type="color" class="form-control form-control-color" id="custom_secondary" name="custom_colors[secondary]" value="<?php echo $userSettings['appearance']['custom_colors']['secondary']; ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="custom_accent" class="form-label">Accent</label>
                                            <input type="color" class="form-control form-control-color" id="custom_accent" name="custom_colors[accent]" value="<?php echo $userSettings['appearance']['custom_colors']['accent']; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="dashboard_layout" class="form-label">Dashboard Layout</label>
                                    <select class="form-select" id="dashboard_layout" name="dashboard_layout">
                                        <option value="default" <?php echo $userSettings['appearance']['dashboard_layout'] === 'default' ? 'selected' : ''; ?>>Default</option>
                                        <option value="compact">Compact</option>
                                        <option value="expanded">Expanded</option>
                                        <option value="custom">Custom</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="chart_style" class="form-label">Chart Style</label>
                                    <select class="form-select" id="chart_style" name="chart_style">
                                        <option value="line" <?php echo $userSettings['appearance']['chart_style'] === 'line' ? 'selected' : ''; ?>>Line</option>
                                        <option value="bar">Bar</option>
                                        <option value="candlestick">Candlestick</option>
                                        <option value="area">Area</option>
                                        <option value="scatter">Scatter</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="chart_theme" class="form-label">Chart Theme</label>
                                    <select class="form-select" id="chart_theme" name="chart_theme">
                                        <option value="default" <?php echo $userSettings['appearance']['chart_theme'] === 'default' ? 'selected' : ''; ?>>Default</option>
                                        <option value="dark">Dark</option>
                                        <option value="light">Light</option>
                                        <option value="colorful">Colorful</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="date_format" class="form-label">Date Format</label>
                                    <input type="text" class="form-control" id="date_format" name="date_format" value="<?php echo $userSettings['appearance']['date_format']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="time_format" class="form-label">Time Format</label>
                                    <select class="form-select" id="time_format" name="time_format">
                                        <option value="24h" <?php echo $userSettings['appearance']['time_format'] === '24h' ? 'selected' : ''; ?>>24 Hour</option>
                                        <option value="12h">12 Hour</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="currency_display" class="form-label">Currency Display</label>
                                    <select class="form-select" id="currency_display" name="currency_display">
                                        <option value="USD" <?php echo $userSettings['appearance']['currency_display'] === 'USD' ? 'selected' : ''; ?>>USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="KRW">KRW</option>
                                        <option value="JPY">JPY</option>
                                        <option value="BTC">BTC</option>
                                        <option value="ETH">ETH</option>
                                        <option value="GBP">GBP</option>
                                        <option value="CAD">CAD</option>
                                        <option value="AUD">AUD</option>
                                        <option value="CNY">CNY</option>
                                        <option value="INR">INR</option>
                                        <option value="BRL">BRL</option>
                                        <option value="RUB">RUB</option>
                                        <option value="ZAR">ZAR</option>
                                        <option value="MXN">MXN</option>
                                        <option value="CHF">CHF</option>
                                        <option value="NOK">NOK</option>
                                        <option value="SEK">SEK</option>
                                        <option value="DKK">DKK</option>
                                        <option value="PLN">PLN</option>
                                        <option value="TRY">TRY</option>
                                        <option value="ILS">ILS</option>
                                        <option value="SAR">SAR</option>
                                        <option value="AED">AED</option>
                                        <option value="HKD">HKD</option>
                                        <option value="SGD">SGD</option>
                                        <option value="MYR">MYR</option>
                                        <option value="IDR">IDR</option>
                                        <option value="THB">THB</option>
                                        <option value="VND">VND</option>
                                        <option value="PHP">PHP</option>
                                        <option value="PKR">PKR</option>
                                        <option value="BDT">BDT</option>
                                        <option value="LKR">LKR</option>
                                        <option value="NPR">NPR</option>
                                        <option value="NZD">NZD</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="number_format" class="form-label">Number Format</label>
                                    <select class="form-select" id="number_format" name="number_format">
                                        <option value="comma" <?php echo $userSettings['appearance']['number_format'] === 'comma' ? 'selected' : ''; ?>>1,000.00 (Comma)</option>
                                        <option value="dot">1.000,00 (Dot)</option>
                                        <option value="space">1 000.00 (Space)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="animation_enabled" name="animation_enabled" <?php echo $userSettings['appearance']['animation_enabled'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="animation_enabled">Enable Animations</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="sound_effects" name="sound_effects" <?php echo $userSettings['appearance']['sound_effects'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="sound_effects">Sound Effects</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="voice_feedback" name="voice_feedback" <?php echo $userSettings['appearance']['voice_feedback'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="voice_feedback">Voice Feedback</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="haptic_feedback" name="haptic_feedback" <?php echo $userSettings['appearance']['haptic_feedback'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="haptic_feedback">Haptic Feedback (Mobile)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="reduced_motion" name="reduced_motion" <?php echo $userSettings['appearance']['reduced_motion'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="reduced_motion">Reduced Motion</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="high_contrast" name="high_contrast" <?php echo $userSettings['appearance']['high_contrast'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="high_contrast">High Contrast Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="large_text" name="large_text" <?php echo $userSettings['appearance']['large_text'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="large_text">Large Text</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="screen_reader_optimized" name="screen_reader_optimized" <?php echo $userSettings['appearance']['screen_reader_optimized'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="screen_reader_optimized">Screen Reader Optimized</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-secondary mt-3 w-100">Save Appearance</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Integrations Section -->
            <div class="tab-pane fade" id="integrations" role="tabpanel" aria-labelledby="integrations-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Integrations Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="integrations">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="telegram_bot" name="telegram_bot" <?php echo $userSettings['integrations']['telegram_bot'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="telegram_bot">Telegram Bot</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="telegram_token" class="form-label">Telegram Token</label>
                                    <input type="text" class="form-control" id="telegram_token" name="telegram_token" value="<?php echo $userSettings['integrations']['telegram_token']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="discord_webhook" class="form-label">Discord Webhook</label>
                                    <input type="url" class="form-control" id="discord_webhook" name="discord_webhook" value="<?php echo $userSettings['integrations']['discord_webhook']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="slack_channel" class="form-label">Slack Channel</label>
                                    <input type="text" class="form-control" id="slack_channel" name="slack_channel" value="<?php echo $userSettings['integrations']['slack_channel']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="email_forwarding" name="email_forwarding" <?php echo $userSettings['integrations']['email_forwarding'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="email_forwarding">Email Forwarding</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Zapier Hooks</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="zapier_hooks[]" value="trade_alert" <?php echo in_array('trade_alert', $userSettings['integrations']['zapier_hooks']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Trade Alert</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="zapier_hooks[]" value="balance_change" <?php echo in_array('balance_change', $userSettings['integrations']['zapier_hooks']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Balance Change</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">IFTTT Applets</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="ifttt_applets[]" value="price_alert" <?php echo in_array('price_alert', $userSettings['integrations']['ifttt_applets']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Price Alert</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="ifttt_applets[]" value="news_feed" <?php echo in_array('news_feed', $userSettings['integrations']['ifttt_applets']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">News Feed</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="google_calendar_sync" name="google_calendar_sync" <?php echo $userSettings['integrations']['google_calendar_sync'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="google_calendar_sync">Google Calendar Sync</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="twitter_auto_post" name="twitter_auto_post" <?php echo $userSettings['integrations']['twitter_auto_post'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="twitter_auto_post">Twitter Auto Post</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="twitter_api_key" class="form-label">Twitter API Key</label>
                                    <input type="text" class="form-control" id="twitter_api_key" name="twitter_api_key" value="<?php echo $userSettings['integrations']['twitter_api_key']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="linkedin_integration" name="linkedin_integration" <?php echo $userSettings['integrations']['linkedin_integration'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="linkedin_integration">LinkedIn Integration</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="facebook_messenger" name="facebook_messenger" <?php echo $userSettings['integrations']['facebook_messenger'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="facebook_messenger">Facebook Messenger</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="whatsapp_business" name="whatsapp_business" <?php echo $userSettings['integrations']['whatsapp_business'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="whatsapp_business">WhatsApp Business</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="signal_app" name="signal_app" <?php echo $userSettings['integrations']['signal_app'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="signal_app">Signal App</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="matrix_bridge" name="matrix_bridge" <?php echo $userSettings['integrations']['matrix_bridge'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="matrix_bridge">Matrix Bridge</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="mastodon" name="mastodon" <?php echo $userSettings['integrations']['mastodon'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="mastodon">Mastodon</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="reddit" name="reddit" <?php echo $userSettings['integrations']['reddit'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="reddit">Reddit</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tumblr" name="tumblr" <?php echo $userSettings['integrations']['tumblr'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="tumblr">Tumblr</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="pinterest" name="pinterest" <?php echo $userSettings['integrations']['pinterest'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="pinterest">Pinterest</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="youtube" name="youtube" <?php echo $userSettings['integrations']['youtube'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="youtube">YouTube</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="twitch" name="twitch" <?php echo $userSettings['integrations']['twitch'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="twitch">Twitch</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="spotify" name="spotify" <?php echo $userSettings['integrations']['spotify'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="spotify">Spotify (Play music on profit)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="netflix" name="netflix" <?php echo $userSettings['integrations']['netflix'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="netflix">Netflix (Pause on trade alert)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="smart_home" name="smart_home" <?php echo $userSettings['integrations']['smart_home'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="smart_home">Smart Home (Lights green on profit)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="wearables" name="wearables" <?php echo $userSettings['integrations']['wearables'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="wearables">Wearables (Watch notifications)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="ar_glasses" name="ar_glasses" <?php echo $userSettings['integrations']['ar_glasses'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="ar_glasses">AR Glasses (Overlay charts)</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success mt-3 w-100">Save Integrations</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Privacy Section -->
            <div class="tab-pane fade" id="privacy" role="tabpanel" aria-labelledby="privacy-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Privacy Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="privacy">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="data_sharing" name="data_sharing" <?php echo $userSettings['privacy']['data_sharing'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="data_sharing">Allow Data Sharing with Partners</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="analytics_tracking" name="analytics_tracking" <?php echo $userSettings['privacy']['analytics_tracking'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="analytics_tracking">Allow Analytics Tracking</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="ad_personalization" name="ad_personalization" <?php echo $userSettings['privacy']['ad_personalization'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="ad_personalization">Allow Ad Personalization</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="public_profile" name="public_profile" <?php echo $userSettings['privacy']['public_profile'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="public_profile">Public Profile</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="search_engine_indexing" name="search_engine_indexing" <?php echo $userSettings['privacy']['search_engine_indexing'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="search_engine_indexing">Allow Search Engine Indexing</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="location_tracking" name="location_tracking" <?php echo $userSettings['privacy']['location_tracking'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="location_tracking">Allow Location Tracking</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="camera_access" name="camera_access" <?php echo $userSettings['privacy']['camera_access'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="camera_access">Allow Camera Access</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="microphone_access" name="microphone_access" <?php echo $userSettings['privacy']['microphone_access'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="microphone_access">Allow Microphone Access</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="contacts_access" name="contacts_access" <?php echo $userSettings['privacy']['contacts_access'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="contacts_access">Allow Contacts Access</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="calendar_access" name="calendar_access" <?php echo $userSettings['privacy']['calendar_access'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="calendar_access">Allow Calendar Access</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="health_data" name="health_data" <?php echo $userSettings['privacy']['health_data'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="health_data">Allow Health Data Access (for stress monitoring during trading)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="biometric_data" name="biometric_data" <?php echo $userSettings['privacy']['biometric_data'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="biometric_data">Allow Biometric Data</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="anonymous_mode" name="anonymous_mode" <?php echo $userSettings['privacy']['anonymous_mode'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="anonymous_mode">Anonymous Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="data_encryption" class="form-label">Data Encryption</label>
                                    <select class="form-select" id="data_encryption" name="data_encryption">
                                        <option value="end_to_end" <?php echo $userSettings['privacy']['data_encryption'] === 'end_to_end' ? 'selected' : ''; ?>>End-to-End</option>
                                        <option value="server_side">Server-Side</option>
                                        <option value="none">None</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="data_retention" class="form-label">Data Retention</label>
                                    <select class="form-select" id="data_retention" name="data_retention">
                                        <option value="30_days" <?php echo $userSettings['privacy']['data_retention'] === '30_days' ? 'selected' : ''; ?>>30 Days</option>
                                        <option value="90_days">90 Days</option>
                                        <option value="1_year">1 Year</option>
                                        <option value="indefinite">Indefinite</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Third-Party Sharing</label>
                                    <input type="text" class="form-control" name="third_party_sharing" value="<?php echo implode(', ', $userSettings['privacy']['third_party_sharing']); ?>" placeholder="Comma separated partners">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-dark mt-3 w-100">Save Privacy</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Billing Section -->
            <div class="tab-pane fade" id="billing" role="tabpanel" aria-labelledby="billing-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Billing Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="billing">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="subscription_plan" class="form-label">Subscription Plan</label>
                                    <select class="form-select" id="subscription_plan" name="subscription_plan">
                                        <option value="free" <?php echo $userSettings['billing']['subscription_plan'] === 'free' ? 'selected' : ''; ?>>Free</option>
                                        <option value="basic">Basic</option>
                                        <option value="pro" <?php echo $userSettings['billing']['subscription_plan'] === 'pro' ? 'selected' : ''; ?>>Pro</option>
                                        <option value="enterprise">Enterprise</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="payment_method" class="form-label">Payment Method</label>
                                    <select class="form-select" id="payment_method" name="payment_method">
                                        <option value="credit_card" <?php echo $userSettings['billing']['payment_method'] === 'credit_card' ? 'selected' : ''; ?>>Credit Card</option>
                                        <option value="paypal">PayPal</option>
                                        <option value="crypto">Crypto</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="card_last4" class="form-label">Card Last 4 Digits</label>
                                    <input type="text" class="form-control" id="card_last4" name="card_last4" value="<?php echo $userSettings['billing']['card_last4']; ?>" maxlength="4">
                                </div>
                                <div class="col-md-6">
                                    <label for="card_expiry" class="form-label">Card Expiry</label>
                                    <input type="text" class="form-control" id="card_expiry" name="card_expiry" value="<?php echo $userSettings['billing']['card_expiry']; ?>" placeholder="MM/YYYY">
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_address" class="form-label">Billing Address</label>
                                    <input type="text" class="form-control" id="billing_address" name="billing_address" value="<?php echo $userSettings['billing']['billing_address']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_city" class="form-label">Billing City</label>
                                    <input type="text" class="form-control" id="billing_city" name="billing_city" value="<?php echo $userSettings['billing']['billing_city']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_state" class="form-label">Billing State</label>
                                    <input type="text" class="form-control" id="billing_state" name="billing_state" value="<?php echo $userSettings['billing']['billing_state']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_zip" class="form-label">Billing Zip</label>
                                    <input type="text" class="form-control" id="billing_zip" name="billing_zip" value="<?php echo $userSettings['billing']['billing_zip']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_country" class="form-label">Billing Country</label>
                                    <select class="form-select" id="billing_country" name="billing_country">
                                        <option value="USA" <?php echo $userSettings['billing']['billing_country'] === 'USA' ? 'selected' : ''; ?>>USA</option>

                                        <option value="Canada">Canada</option>
                                        <option value="UK">UK</option>

                                    </select>
                                </div>
                                <div class="col-12">
                                    <h6>Invoice History</h6>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Date</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Download</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($userSettings['billing']['invoice_history'] as $invoice): ?>
                                                    <tr>
                                                        <td><?php echo $invoice['id']; ?></td>
                                                        <td><?php echo $invoice['date']; ?></td>
                                                        <td>$<?php echo $invoice['amount']; ?></td>
                                                        <td><span class="badge bg-success"><?php echo ucfirst($invoice['status']); ?></span></td>
                                                        <td><a href="<?php echo $invoice['invoice_pdf']; ?>" class="btn btn-sm btn-primary">Download</a></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="auto_renew" name="auto_renew" <?php echo $userSettings['billing']['auto_renew'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="auto_renew">Auto Renew Subscription</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="referral_code" class="form-label">Referral Code</label>
                                    <input type="text" class="form-control" id="referral_code" name="referral_code" value="<?php echo $userSettings['billing']['referral_code']; ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Referred Users</label>
                                    <p class="form-control-plaintext"><?php echo $userSettings['billing']['referred_users']; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Rewards Earned</label>
                                    <p class="form-control-plaintext">$<?php echo $userSettings['billing']['rewards_earned']; ?></p>
                                </div>
                                <div class="col-12">
                                    <label for="promo_codes" class="form-label">Promo Codes (comma separated)</label>
                                    <input type="text" class="form-control" id="promo_codes" name="promo_codes" value="<?php echo implode(', ', $userSettings['billing']['promo_codes']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="tax_id" class="form-label">Tax ID</label>
                                    <input type="text" class="form-control" id="tax_id" name="tax_id" value="<?php echo $userSettings['billing']['tax_id']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="vat_number" class="form-label">VAT Number</label>
                                    <input type="text" class="form-control" id="vat_number" name="vat_number" value="<?php echo $userSettings['billing']['vat_number']; ?>">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3 w-100">Save Billing</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Advanced Section -->
            <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Advanced Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="advanced">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="api_rate_limit" class="form-label">API Rate Limit (per minute)</label>
                                    <input type="number" class="form-control" id="api_rate_limit" name="api_rate_limit" value="<?php echo $userSettings['advanced']['api_rate_limit']; ?>" min="100">
                                </div>
                                <div class="col-12">
                                    <label for="custom_css" class="form-label">Custom CSS</label>
                                    <textarea class="form-control" id="custom_css" name="custom_css" rows="5"><?php echo $userSettings['advanced']['custom_css']; ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="custom_js" class="form-label">Custom JS</label>
                                    <textarea class="form-control" id="custom_js" name="custom_js" rows="5"><?php echo $userSettings['advanced']['custom_js']; ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="debug_mode" name="debug_mode" <?php echo $userSettings['advanced']['debug_mode'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="debug_mode">Debug Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="beta_features" name="beta_features" <?php echo $userSettings['advanced']['beta_features'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="beta_features">Enable Beta Features</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="ai_assistant" class="form-label">AI Assistant</label>
                                    <select class="form-select" id="ai_assistant" name="ai_assistant">
                                        <option value="grok" <?php echo $userSettings['advanced']['ai_assistant'] === 'grok' ? 'selected' : ''; ?>>Grok</option>
                                        <option value="chatgpt">ChatGPT</option>
                                        <option value="claude">Claude</option>
                                        <option value="gemini">Gemini</option>
                                        <option value="llama">Llama</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="voice_commands" name="voice_commands" <?php echo $userSettings['advanced']['voice_commands'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="voice_commands">Voice Commands</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="vr_mode" name="vr_mode" <?php echo $userSettings['advanced']['vr_mode'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="vr_mode">VR Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="holographic_display" name="holographic_display" <?php echo $userSettings['advanced']['holographic_display'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="holographic_display">Holographic Display</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="neural_link_integration" name="neural_link_integration" <?php echo $userSettings['advanced']['neural_link_integration'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="neural_link_integration">Neural Link Integration</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="quantum_computing_boost" name="quantum_computing_boost" <?php echo $userSettings['advanced']['quantum_computing_boost'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="quantum_computing_boost">Quantum Computing Boost</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="time_travel_debug" name="time_travel_debug" <?php echo $userSettings['advanced']['time_travel_debug'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="time_travel_debug">Time Travel Debug (Simulate Future)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="multiverse_trading" name="multiverse_trading" <?php echo $userSettings['advanced']['multiverse_trading'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="multiverse_trading">Multiverse Trading (Parallel Strategies)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="mind_reading_alerts" name="mind_reading_alerts" <?php echo $userSettings['advanced']['mind_reading_alerts'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="mind_reading_alerts">Mind Reading Alerts (Predict Intent)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="teleport_wallet" name="teleport_wallet" <?php echo $userSettings['advanced']['teleport_wallet'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="teleport_wallet">Teleport Wallet (Instant Transfer)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="alien_tech_upgrade" name="alien_tech_upgrade" <?php echo $userSettings['advanced']['alien_tech_upgrade'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="alien_tech_upgrade">Alien Tech Upgrade (Extraterrestrial Algorithms)</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="log_level" class="form-label">Log Level</label>
                                    <select class="form-select" id="log_level" name="log_level">
                                        <option value="debug" <?php echo $userSettings['advanced']['log_level'] === 'debug' ? 'selected' : ''; ?>>Debug</option>
                                        <option value="info" <?php echo $userSettings['advanced']['log_level'] === 'info' ? 'selected' : ''; ?>>Info</option>
                                        <option value="warn">Warn</option>
                                        <option value="error">Error</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="cache_duration" class="form-label">Cache Duration (seconds)</label>
                                    <input type="number" class="form-control" id="cache_duration" name="cache_duration" value="<?php echo $userSettings['advanced']['cache_duration']; ?>" min="60">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="offline_mode" name="offline_mode" <?php echo $userSettings['advanced']['offline_mode'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="offline_mode">Offline Mode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="pwa_installed" name="pwa_installed" <?php echo $userSettings['advanced']['pwa_installed'] ? 'checked' : ''; ?> disabled>
                                        <label class="form-check-label" for="pwa_installed">PWA Installed</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="service_worker" name="service_worker" <?php echo $userSettings['advanced']['service_worker'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="service_worker">Enable Service Worker</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="web3_wallet_connect" name="web3_wallet_connect" <?php echo $userSettings['advanced']['web3_wallet_connect'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="web3_wallet_connect">Web3 Wallet Connect</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="nft_avatar" name="nft_avatar" <?php echo $userSettings['advanced']['nft_avatar'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="nft_avatar">Use NFT as Avatar</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-dark mt-3 w-100">Save Advanced</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Support Section -->
            <div class="tab-pane fade" id="support" role="tabpanel" aria-labelledby="support-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Support Settings</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="support">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="preferred_contact" class="form-label">Preferred Contact Method</label>
                                    <select class="form-select" id="preferred_contact" name="preferred_contact">
                                        <option value="email" <?php echo $userSettings['support']['preferred_contact'] === 'email' ? 'selected' : ''; ?>>Email</option>
                                        <option value="chat">Chat</option>
                                        <option value="phone">Phone</option>
                                        <option value="ticket">Ticket</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="support_language" class="form-label">Support Language</label>
                                    <select class="form-select" id="support_language" name="support_language">
                                        <option value="English" <?php echo $userSettings['support']['support_language'] === 'English' ? 'selected' : ''; ?>>English</option>
                                        // Same long list as language
                                        <option value="Korean">Korean</option>
                                        // ... (omit)
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="escalation_threshold" class="form-label">Escalation Threshold (days)</label>
                                    <input type="number" class="form-control" id="escalation_threshold" name="escalation_threshold" value="<?php echo $userSettings['support']['escalation_threshold']; ?>" min="1">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="chat_support" name="chat_support" <?php echo $userSettings['support']['chat_support'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="chat_support">Enable Chat Support</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="phone_support" name="phone_support" <?php echo $userSettings['support']['phone_support'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="phone_support">Enable Phone Support</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <h6>Support Tickets</h6>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Subject</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Priority</th>
                                                    <th>Assigned To</th>
                                                    <th>Resolution Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($userSettings['support']['support_tickets'] as $ticket): ?>
                                                    <tr>
                                                        <td><?php echo $ticket['id']; ?></td>
                                                        <td><?php echo $ticket['subject']; ?></td>
                                                        <td><span class="badge bg-<?php echo $ticket['status'] === 'resolved' ? 'success' : ($ticket['status'] === 'open' ? 'danger' : 'warning'); ?>"><?php echo ucfirst($ticket['status']); ?></span></td>
                                                        <td><?php echo $ticket['date']; ?></td>
                                                        <td><?php echo ucfirst($ticket['priority']); ?></td>
                                                        <td><?php echo $ticket['assigned_to']; ?></td>
                                                        <td><?php echo $ticket['resolution_time']; ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-info mt-3" data-bs-toggle="modal" data-bs-target="#newTicketModal">Open New Ticket</button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-info mt-3 w-100">Save Support</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Account Section -->
            <div class="tab-pane fade" id="account" role="tabpanel" aria-labelledby="account-tab">
                <div class="card shadow-lg">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Account Management</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="section" value="account">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="export_data_format" class="form-label">Export Data Format</label>
                                    <select class="form-select" id="export_data_format" name="export_data_format">
                                        <option value="json" <?php echo $userSettings['account']['export_data_format'] === 'json' ? 'selected' : ''; ?>>JSON</option>
                                        <option value="csv">CSV</option>
                                        <option value="pdf">PDF</option>
                                        <option value="xml">XML</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Export Include</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="export_include[]" value="profile" <?php echo in_array('profile', $userSettings['account']['export_include']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Profile</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="export_include[]" value="transactions" <?php echo in_array('transactions', $userSettings['account']['export_include']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Transactions</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="export_include[]" value="settings" <?php echo in_array('settings', $userSettings['account']['export_include']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Settings</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="export_include[]" value="logs" <?php echo in_array('logs', $userSettings['account']['export_include']) ? 'checked' : ''; ?>>
                                        <label class="form-check-label">Logs</label>
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-3" id="exportData">Export Data</button>
                                </div>
                                <div class="col-md-6">
                                    <label for="data_backup_frequency" class="form-label">Data Backup Frequency</label>
                                    <select class="form-select" id="data_backup_frequency" name="data_backup_frequency">
                                        <option value="daily" >Daily</option>
                                        <option value="weekly" <?php echo $userSettings['account']['data_backup_frequency'] === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="manual">Manual</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="auto_backup" name="auto_backup" <?php echo $userSettings['account']['auto_backup'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="auto_backup">Auto Backup</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Backup</label>
                                    <p class="form-control-plaintext"><?php echo $userSettings['account']['last_backup']; ?></p>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="delete_account_confirmation" name="delete_account_confirmation" <?php echo $userSettings['account']['delete_account_confirmation'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="delete_account_confirmation">I want to delete my account</label>
                                    </div>
                                    <div id="deleteReason" style="<?php echo $userSettings['account']['delete_account_confirmation'] ? '' : 'display:none;'; ?>">
                                        <label for="delete_reason" class="form-label">Reason for Deletion</label>
                                        <textarea class="form-control" id="delete_reason" name="delete_reason" rows="3"><?php echo $userSettings['account']['delete_reason']; ?></textarea>
                                    </div>
                                    <button type="button" class="btn btn-danger mt-3" id="deleteAccount" disabled>Delete Account</button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger mt-3 w-100">Save Account</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Ticket Modal -->
    <div class="modal fade" id="newTicketModal" tabindex="-1" aria-labelledby="newTicketLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="newTicketLabel">Open New Support Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="ticketSubject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="ticketSubject">
                        </div>
                        <div class="mb-3">
                            <label for="ticketDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="ticketDescription" rows="5"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="ticketPriority" class="form-label">Priority</label>
                            <select class="form-select" id="ticketPriority">
                                <option>Low</option>
                                <option>Medium</option>
                                <option>High</option>
                                <option>Critical</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Submit Ticket</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/6.65.7/mode/python/python.min.js"></script>
    <script src="../../js/commons.js"></script>
    <script src="../../js/settings.js"></script>
</body>
</html>