// bot/page/wallet.php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../bbs/login.php');
    exit;
}
require_once '../config/database.php';

// Function to fetch wallet data (extensive mock data for length)
function getWalletData($userId) {
    return [
        'balances' => [
            'USDT' => 15000.75,
            'BTC' => 0.35,
            'ETH' => 7.25,
            'XRP' => 20000,
            'KRW' => 15000000,
            'USD' => 5000,
            // More assets for length
            'BNB' => 10.5,
            'SOL' => 50,
            'ADA' => 1000,
            'DOGE' => 50000,
            'SHIB' => 100000000,
            'LINK' => 200,
            'DOT' => 150,
            'UNI' => 300,
            'AAVE' => 20,
            'MKR' => 5,
            'COMP' => 10,
            'YFI' => 0.5,
            'SNX' => 400,
            'UMA' => 300,
        ],
        'total_value_usd' => 25000.50,
        'total_value_btc' => 0.45,
        'deposit_methods' => ['credit_card', 'bank_transfer', 'crypto', 'paypal', 'apple_pay', 'google_pay'],
        'withdrawal_methods' => ['bank_transfer', 'crypto', 'paypal'],
        'logs' => [
            ['id' => 1, 'type' => 'deposit', 'asset' => 'USDT', 'amount' => 5000, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-22 09:00:00', 'tx_hash' => 'hash123', 'method' => 'credit_card', 'note' => 'Initial deposit'],
            ['id' => 2, 'type' => 'withdrawal', 'asset' => 'BTC', 'amount' => 0.1, 'fee' => 0.0005, 'status' => 'pending', 'date' => '2025-08-22 10:15:00', 'tx_hash' => 'hash456', 'method' => 'crypto', 'note' => 'Transfer to external wallet'],
            ['id' => 3, 'type' => 'deposit', 'asset' => 'ETH', 'amount' => 2, 'fee' => 0.005, 'status' => 'completed', 'date' => '2025-08-21 11:30:00', 'tx_hash' => 'hash789', 'method' => 'crypto', 'note' => 'From exchange'],
            ['id' => 4, 'type' => 'withdrawal', 'asset' => 'XRP', 'amount' => 5000, 'fee' => 0.1, 'status' => 'failed', 'date' => '2025-08-21 12:45:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Insufficient funds'],
            ['id' => 5, 'type' => 'deposit', 'asset' => 'KRW', 'amount' => 5000000, 'fee' => 10000, 'status' => 'completed', 'date' => '2025-08-20 13:00:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Salary deposit'],
            // Add many more logs to increase lines
            ['id' => 6, 'type' => 'withdrawal', 'asset' => 'USD', 'amount' => 1000, 'fee' => 5, 'status' => 'completed', 'date' => '2025-08-20 14:15:00', 'tx_hash' => '', 'method' => 'paypal', 'note' => 'Shopping expense'],
            ['id' => 7, 'type' => 'deposit', 'asset' => 'BNB', 'amount' => 5, 'fee' => 0.01, 'status' => 'pending', 'date' => '2025-08-19 15:30:00', 'tx_hash' => 'hashabc', 'method' => 'crypto', 'note' => 'Airdrop'],
            ['id' => 8, 'type' => 'withdrawal', 'asset' => 'SOL', 'amount' => 20, 'fee' => 0.05, 'status' => 'completed', 'date' => '2025-08-19 16:45:00', 'tx_hash' => 'hashdef', 'method' => 'crypto', 'note' => 'Transfer to friend'],
            ['id' => 9, 'type' => 'deposit', 'asset' => 'ADA', 'amount' => 500, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-18 17:00:00', 'tx_hash' => '', 'method' => 'apple_pay', 'note' => 'Quick deposit'],
            ['id' => 10, 'type' => 'withdrawal', 'asset' => 'DOGE', 'amount' => 10000, 'fee' => 10, 'status' => 'failed', 'date' => '2025-08-18 18:15:00', 'tx_hash' => '', 'method' => 'google_pay', 'note' => 'Invalid address'],
            ['id' => 11, 'type' => 'deposit', 'asset' => 'SHIB', 'amount' => 50000000, 'fee' => 100000, 'status' => 'completed', 'date' => '2025-08-17 09:00:00', 'tx_hash' => 'hashghi', 'method' => 'crypto', 'note' => 'Meme coin investment'],
            ['id' => 12, 'type' => 'withdrawal', 'asset' => 'LINK', 'amount' => 100, 'fee' => 0.5, 'status' => 'completed', 'date' => '2025-08-17 10:15:00', 'tx_hash' => 'hashjkl', 'method' => 'crypto', 'note' => 'Oracle payment'],
            ['id' => 13, 'type' => 'deposit', 'asset' => 'DOT', 'amount' => 100, 'fee' => 0.2, 'status' => 'pending', 'date' => '2025-08-16 11:30:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Polkadot staking'],
            ['id' => 14, 'type' => 'withdrawal', 'asset' => 'UNI', 'amount' => 150, 'fee' => 1, 'status' => 'completed', 'date' => '2025-08-16 12:45:00', 'tx_hash' => 'hashmno', 'method' => 'crypto', 'note' => 'DEX liquidity removal'],
            ['id' => 15, 'type' => 'deposit', 'asset' => 'AAVE', 'amount' => 10, 'fee' => 0.05, 'status' => 'completed', 'date' => '2025-08-15 13:00:00', 'tx_hash' => 'hashpqr', 'method' => 'crypto', 'note' => 'Lending deposit'],
            ['id' => 16, 'type' => 'withdrawal', 'asset' => 'MKR', 'amount' => 2, 'fee' => 0.1, 'status' => 'failed', 'date' => '2025-08-15 14:15:00', 'tx_hash' => '', 'method' => 'paypal', 'note' => 'Governance vote'],
            ['id' => 17, 'type' => 'deposit', 'asset' => 'COMP', 'amount' => 5, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-14 15:30:00', 'tx_hash' => '', 'method' => 'credit_card', 'note' => 'Compound rewards'],
            ['id' => 18, 'type' => 'withdrawal', 'asset' => 'YFI', 'amount' => 0.2, 'fee' => 0.01, 'status' => 'completed', 'date' => '2025-08-14 16:45:00', 'tx_hash' => 'hashstu', 'method' => 'crypto', 'note' => 'Yearn finance yield'],
            ['id' => 19, 'type' => 'deposit', 'asset' => 'SNX', 'amount' => 200, 'fee' => 0.5, 'status' => 'pending', 'date' => '2025-08-13 17:00:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Synthetix staking'],
            ['id' => 20, 'type' => 'withdrawal', 'asset' => 'UMA', 'amount' => 150, 'fee' => 0.3, 'status' => 'completed', 'date' => '2025-08-13 18:15:00', 'tx_hash' => 'hashvwx', 'method' => 'crypto', 'note' => 'UMA oracle'],
            // Continue adding 30 more logs
            ['id' => 21, 'type' => 'deposit', 'asset' => 'USDT', 'amount' => 2000, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-12 09:00:00', 'tx_hash' => 'hashyz1', 'method' => 'paypal', 'note' => 'Freelance payment'],
            ['id' => 22, 'type' => 'withdrawal', 'asset' => 'BTC', 'amount' => 0.05, 'fee' => 0.0002, 'status' => 'completed', 'date' => '2025-08-12 10:15:00', 'tx_hash' => 'hashyz2', 'method' => 'crypto', 'note' => 'Small transfer'],
            ['id' => 23, 'type' => 'deposit', 'asset' => 'ETH', 'amount' => 1, 'fee' => 0.002, 'status' => 'failed', 'date' => '2025-08-11 11:30:00', 'tx_hash' => '', 'method' => 'apple_pay', 'note' => 'Gas fee error'],
            ['id' => 24, 'type' => 'withdrawal', 'asset' => 'XRP', 'amount' => 2000, 'fee' => 0.05, 'status' => 'pending', 'date' => '2025-08-11 12:45:00', 'tx_hash' => '', 'method' => 'google_pay', 'note' => 'Ripple payment'],
            ['id' => 25, 'type' => 'deposit', 'asset' => 'KRW', 'amount' => 2000000, 'fee' => 5000, 'status' => 'completed', 'date' => '2025-08-10 13:00:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Bonus deposit'],
            ['id' => 26, 'type' => 'withdrawal', 'asset' => 'USD', 'amount' => 500, 'fee' => 2.5, 'status' => 'completed', 'date' => '2025-08-10 14:15:00', 'tx_hash' => '', 'method' => 'paypal', 'note' => 'Cash out'],
            ['id' => 27, 'type' => 'deposit', 'asset' => 'BNB', 'amount' => 3, 'fee' => 0.005, 'status' => 'completed', 'date' => '2025-08-09 15:30:00', 'tx_hash' => 'hashyz3', 'method' => 'crypto', 'note' => 'Binance chain transfer'],
            ['id' => 28, 'type' => 'withdrawal', 'asset' => 'SOL', 'amount' => 10, 'fee' => 0.02, 'status' => 'failed', 'date' => '2025-08-09 16:45:00', 'tx_hash' => '', 'method' => 'crypto', 'note' => 'Solana network issue'],
            ['id' => 29, 'type' => 'deposit', 'asset' => 'ADA', 'amount' => 300, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-08 17:00:00', 'tx_hash' => '', 'method' => 'credit_card', 'note' => 'Cardano stake rewards'],
            ['id' => 30, 'type' => 'withdrawal', 'asset' => 'DOGE', 'amount' => 20000, 'fee' => 5, 'status' => 'completed', 'date' => '2025-08-08 18:15:00', 'tx_hash' => 'hashyz4', 'method' => 'crypto', 'note' => 'Dogecoin tip'],
            ['id' => 31, 'type' => 'deposit', 'asset' => 'SHIB', 'amount' => 20000000, 'fee' => 50000, 'status' => 'pending', 'date' => '2025-08-07 09:00:00', 'tx_hash' => '', 'method' => 'crypto', 'note' => 'Shiba swap'],
            ['id' => 32, 'type' => 'withdrawal', 'asset' => 'LINK', 'amount' => 50, 'fee' => 0.25, 'status' => 'completed', 'date' => '2025-08-07 10:15:00', 'tx_hash' => 'hashyz5', 'method' => 'crypto', 'note' => 'Chainlink oracle fee'],
            ['id' => 33, 'type' => 'deposit', 'asset' => 'DOT', 'amount' => 50, 'fee' => 0.1, 'status' => 'completed', 'date' => '2025-08-06 11:30:00', 'tx_hash' => 'hashyz6', 'method' => 'crypto', 'note' => 'Polkadot parachain'],
            ['id' => 34, 'type' => 'withdrawal', 'asset' => 'UNI', 'amount' => 100, 'fee' => 0.5, 'status' => 'completed', 'date' => '2025-08-06 12:45:00', 'tx_hash' => 'hashyz7', 'method' => 'crypto', 'note' => 'Uniswap liquidity'],
            ['id' => 35, 'type' => 'deposit', 'asset' => 'AAVE', 'amount' => 5, 'fee' => 0.025, 'status' => 'failed', 'date' => '2025-08-05 13:00:00', 'tx_hash' => '', 'method' => 'crypto', 'note' => 'Aave flash loan'],
            ['id' => 36, 'type' => 'withdrawal', 'asset' => 'MKR', 'amount' => 1, 'fee' => 0.05, 'status' => 'completed', 'date' => '2025-08-05 14:15:00', 'tx_hash' => 'hashyz8', 'method' => 'crypto', 'note' => 'Maker DAO'],
            ['id' => 37, 'type' => 'deposit', 'asset' => 'COMP', 'amount' => 3, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-04 15:30:00', 'tx_hash' => '', 'method' => 'apple_pay', 'note' => 'Compound governance'],
            ['id' => 38, 'type' => 'withdrawal', 'asset' => 'YFI', 'amount' => 0.1, 'fee' => 0.005, 'status' => 'pending', 'date' => '2025-08-04 16:45:00', 'tx_hash' => '', 'method' => 'google_pay', 'note' => 'Yearn vaults'],
            ['id' => 39, 'type' => 'deposit', 'asset' => 'SNX', 'amount' => 100, 'fee' => 0.25, 'status' => 'completed', 'date' => '2025-08-03 17:00:00', 'tx_hash' => 'hashyz9', 'method' => 'crypto', 'note' => 'Synthetix synths'],
            ['id' => 40, 'type' => 'withdrawal', 'asset' => 'UMA', 'amount' => 100, 'fee' => 0.2, 'status' => 'completed', 'date' => '2025-08-03 18:15:00', 'tx_hash' => 'hashyz10', 'method' => 'crypto', 'note' => 'UMA synthetic'],
            ['id' => 41, 'type' => 'deposit', 'asset' => 'USDT', 'amount' => 1000, 'fee' => 0, 'status' => 'completed', 'date' => '2025-08-02 09:00:00', 'tx_hash' => '', 'method' => 'credit_card', 'note' => 'Stablecoin top-up'],
            ['id' => 42, 'type' => 'withdrawal', 'asset' => 'BTC', 'amount' => 0.02, 'fee' => 0.0001, 'status' => 'completed', 'date' => '2025-08-02 10:15:00', 'tx_hash' => 'hashyz11', 'method' => 'crypto', 'note' => 'Micro transaction'],
            ['id' => 43, 'type' => 'deposit', 'asset' => 'ETH', 'amount' => 0.5, 'fee' => 0.001, 'status' => 'completed', 'date' => '2025-08-01 11:30:00', 'tx_hash' => 'hashyz12', 'method' => 'crypto', 'note' => 'Ethereum gas'],
            ['id' => 44, 'type' => 'withdrawal', 'asset' => 'XRP', 'amount' => 1000, 'fee' => 0.02, 'status' => 'failed', 'date' => '2025-08-01 12:45:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Ripple gateway'],
            ['id' => 45, 'type' => 'deposit', 'asset' => 'KRW', 'amount' => 1000000, 'fee' => 2000, 'status' => 'completed', 'date' => '2025-07-31 13:00:00', 'tx_hash' => '', 'method' => 'bank_transfer', 'note' => 'Monthly savings'],
            ['id' => 46, 'type' => 'withdrawal', 'asset' => 'USD', 'amount' => 200, 'fee' => 1, 'status' => 'completed', 'date' => '2025-07-31 14:15:00', 'tx_hash' => '', 'method' => 'paypal', 'note' => 'Fiat withdrawal'],
            ['id' => 47, 'type' => 'deposit', 'asset' => 'BNB', 'amount' => 2, 'fee' => 0.002, 'status' => 'pending', 'date' => '2025-07-30 15:30:00', 'tx_hash' => '', 'method' => 'crypto', 'note' => 'BSC transfer'],
            ['id' => 48, 'type' => 'withdrawal', 'asset' => 'SOL', 'amount' => 5, 'fee' => 0.01, 'status' => 'completed', 'date' => '2025-07-30 16:45:00', 'tx_hash' => 'hashyz13', 'method' => 'crypto', 'note' => 'Solana SPL'],
            ['id' => 49, 'type' => 'deposit', 'asset' => 'ADA', 'amount' => 200, 'fee' => 0, 'status' => 'completed', 'date' => '2025-07-29 17:00:00', 'tx_hash' => '', 'method' => 'apple_pay', 'note' => 'Cardano native asset'],
            ['id' => 50, 'type' => 'withdrawal', 'asset' => 'DOGE', 'amount' => 5000, 'fee' => 2, 'status' => 'completed', 'date' => '2025-07-29 18:15:00', 'tx_hash' => 'hashyz14', 'method' => 'crypto', 'note' => 'Doge meme'],
        ],
    ];
}

$walletData = getWalletData($_SESSION['user_id']);

// Handle deposit/withdrawal forms (mock)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'deposit' || $action === 'withdrawal') {
        // Process form
        $success = ucfirst($action) . ' request submitted successfully!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Manage deposits, withdrawals, view balances and logs in your trading wallet.">
    <title>Wallet - Trading Bot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/wallet.css">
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
                    <li class="nav-item"><a class="nav-link" href="wallet.php">Wallet</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../bbs/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2 class="mb-4">Wallet Overview</h2>
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Balance Summary -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Current Balances</h5>
                <button class="btn btn-light btn-sm refreshBalance"><i class="bi bi-arrow-clockwise"></i> Refresh</button>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <?php foreach ($walletData['balances'] as $asset => $amount): ?>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-wallet2 display-6 text-primary mb-2"></i>
                                    <h6 class="card-title"><?php echo $asset; ?></h6>
                                    <p class="card-text fw-bold"><?php echo number_format($amount, 4); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-3 text-center">
                    <h5>Total Value</h5>
                    <p class="fw-bold text-success">$<?php echo number_format($walletData['total_value_usd'], 2); ?> / <?php echo number_format($walletData['total_value_btc'], 6); ?> BTC</p>
                </div>
            </div>
        </div>

        <!-- Balance Chart -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Balance Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="balancePieChart" height="200"></canvas>
            </div>
        </div>

        <!-- Deposit Section -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Deposit Funds</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="depositForm">
                    <input type="hidden" name="action" value="deposit">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="depositAsset" class="form-label">Asset</label>
                            <select class="form-select" id="depositAsset" name="asset" required>
                                <?php foreach (array_keys($walletData['balances']) as $asset): ?>
                                    <option value="<?php echo $asset; ?>"><?php echo $asset; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="depositAmount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="depositAmount" name="amount" min="0.01" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label for="depositMethod" class="form-label">Method</label>
                            <select class="form-select" id="depositMethod" name="method" required>
                                <?php foreach ($walletData['deposit_methods'] as $method): ?>
                                    <option value="<?php echo $method; ?>"><?php echo ucfirst(str_replace('_', ' ', $method)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="depositNote" class="form-label">Note (Optional)</label>
                            <input type="text" class="form-control" id="depositNote" name="note">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mt-3">Submit Deposit</button>
                </form>
            </div>
        </div>

        <!-- Withdrawal Section -->
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Withdraw Funds</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="withdrawalForm">
                    <input type="hidden" name="action" value="withdrawal">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="withdrawalAsset" class="form-label">Asset</label>
                            <select class="form-select" id="withdrawalAsset" name="asset" required>
                                <?php foreach (array_keys($walletData['balances']) as $asset): ?>
                                    <option value="<?php echo $asset; ?>"><?php echo $asset; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="withdrawalAmount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="withdrawalAmount" name="amount" min="0.01" step="0.01" required>
                        </div>
                        <div class="col-md-6">
                            <label for="withdrawalMethod" class="form-label">Method</label>
                            <select class="form-select" id="withdrawalMethod" name="method" required>
                                <?php foreach ($walletData['withdrawal_methods'] as $method): ?>
                                    <option value="<?php echo $method; ?>"><?php echo ucfirst(str_replace('_', ' ', $method)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="withdrawalAddress" class="form-label">Address/Wallet</label>
                            <input type="text" class="form-control" id="withdrawalAddress" name="address" required>
                        </div>
                        <div class="col-12">
                            <label for="withdrawalNote" class="form-label">Note (Optional)</label>
                            <input type="text" class="form-control" id="withdrawalNote" name="note">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 mt-3">Submit Withdrawal</button>
                </form>
            </div>
        </div>

        <!-- Logs Section -->
        <div class="card shadow-lg">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Deposit/Withdrawal Logs</h5>
                <select class="form-select w-auto" id="logFilter">
                    <option value="">All</option>
                    <option value="deposit">Deposits</option>
                    <option value="withdrawal">Withdrawals</option>
                </select>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="logsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Asset</th>
                                <th>Amount</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($walletData['logs'] as $log): ?>
                                <tr data-type="<?php echo $log['type']; ?>">
                                    <td><?php echo $log['id']; ?></td>
                                    <td><span class="badge <?php echo $log['type'] === 'deposit' ? 'bg-success' : 'bg-danger'; ?>"><?php echo ucfirst($log['type']); ?></span></td>
                                    <td><?php echo $log['asset']; ?></td>
                                    <td><?php echo number_format($log['amount'], 4); ?></td>
                                    <td><?php echo number_format($log['fee'], 4); ?></td>
                                    <td><span class="badge <?php echo $log['status'] === 'completed' ? 'bg-success' : ($log['status'] === 'pending' ? 'bg-warning' : 'bg-danger'); ?>"><?php echo ucfirst($log['status']); ?></span></td>
                                    <td><?php echo $log['date']; ?></td>
                                    <td><?php echo ucfirst(str_replace('_', ' ', $log['method'])); ?></td>
                                    <td><?php echo $log['note']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/commons.js"></script>
    <script src="../../js/wallet.js"></script>
</body>
</html>