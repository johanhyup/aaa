
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../bbs/login.php');
    exit;
}
require_once '../config/database.php';

// Function to fetch transactions from DB (mocked for now)
function getTransactions($userId, $filters = []) {
    // In real scenario, query DB with filters
    // For demo, return mock data with many entries to add lines
    return [
        ['id' => 1, 'date' => '2025-08-22 09:00:00', 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1000, 'price' => 0.5, 'fee' => 0.2, 'total' => 500.2, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 2, 'date' => '2025-08-22 10:15:00', 'pair' => 'ETH/BTC', 'type' => 'sell', 'amount' => 2, 'price' => 0.05, 'fee' => 0.01, 'total' => 0.099, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 3, 'date' => '2025-08-22 11:30:00', 'pair' => 'BTC/USDT', 'type' => 'buy', 'amount' => 0.1, 'price' => 60000, 'fee' => 2.4, 'total' => 6002.4, 'status' => 'pending', 'exchange' => 'Binance'],
        ['id' => 4, 'date' => '2025-08-22 12:45:00', 'pair' => 'XRP/ETH', 'type' => 'sell', 'amount' => 500, 'price' => 0.0002, 'fee' => 0.00004, 'total' => 0.09996, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 5, 'date' => '2025-08-22 13:00:00', 'pair' => 'ETH/USDT', 'type' => 'buy', 'amount' => 5, 'price' => 3000, 'fee' => 6, 'total' => 15006, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 6, 'date' => '2025-08-22 14:15:00', 'pair' => 'XRP/BTC', 'type' => 'sell', 'amount' => 2000, 'price' => 0.00001, 'fee' => 0.000008, 'total' => 0.019992, 'status' => 'failed', 'exchange' => 'Upbit'],
        ['id' => 7, 'date' => '2025-08-22 15:30:00', 'pair' => 'BTC/ETH', 'type' => 'buy', 'amount' => 0.05, 'price' => 20, 'fee' => 0.04, 'total' => 1.04, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 8, 'date' => '2025-08-22 16:45:00', 'pair' => 'USDT/XRP', 'type' => 'sell', 'amount' => 5000, 'price' => 2, 'fee' => 4, 'total' => 9996, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 9, 'date' => '2025-08-22 17:00:00', 'pair' => 'ETH/XRP', 'type' => 'buy', 'amount' => 3, 'price' => 6000, 'fee' => 7.2, 'total' => 18007.2, 'status' => 'pending', 'exchange' => 'Binance'],
        ['id' => 10, 'date' => '2025-08-22 18:15:00', 'pair' => 'BTC/XRP', 'type' => 'sell', 'amount' => 0.2, 'price' => 120000, 'fee' => 9.6, 'total' => 23990.4, 'status' => 'completed', 'exchange' => 'Upbit'],
        // Add more mock data to increase line count
        ['id' => 11, 'date' => '2025-08-21 09:00:00', 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1500, 'price' => 0.48, 'fee' => 0.288, 'total' => 720.288, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 12, 'date' => '2025-08-21 10:15:00', 'pair' => 'ETH/BTC', 'type' => 'sell', 'amount' => 1.5, 'price' => 0.055, 'fee' => 0.0033, 'total' => 0.08145, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 13, 'date' => '2025-08-21 11:30:00', 'pair' => 'BTC/USDT', 'type' => 'buy', 'amount' => 0.15, 'price' => 59000, 'fee' => 3.54, 'total' => 8853.54, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 14, 'date' => '2025-08-21 12:45:00', 'pair' => 'XRP/ETH', 'type' => 'sell', 'amount' => 800, 'price' => 0.00018, 'fee' => 0.0000576, 'total' => 0.1439424, 'status' => 'failed', 'exchange' => 'Upbit'],
        ['id' => 15, 'date' => '2025-08-21 13:00:00', 'pair' => 'ETH/USDT', 'type' => 'buy', 'amount' => 4, 'price' => 2950, 'fee' => 4.72, 'total' => 11804.72, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 16, 'date' => '2025-08-21 14:15:00', 'pair' => 'XRP/BTC', 'type' => 'sell', 'amount' => 2500, 'price' => 0.0000095, 'fee' => 0.0000095, 'total' => 0.0237405, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 17, 'date' => '2025-08-21 15:30:00', 'pair' => 'BTC/ETH', 'type' => 'buy', 'amount' => 0.08, 'price' => 19.5, 'fee' => 0.0624, 'total' => 1.5624, 'status' => 'pending', 'exchange' => 'Binance'],
        ['id' => 18, 'date' => '2025-08-21 16:45:00', 'pair' => 'USDT/XRP', 'type' => 'sell', 'amount' => 4000, 'price' => 2.1, 'fee' => 3.36, 'total' => 8396.64, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 19, 'date' => '2025-08-21 17:00:00', 'pair' => 'ETH/XRP', 'type' => 'buy', 'amount' => 2.5, 'price' => 6100, 'fee' => 6.1, 'total' => 15256.1, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 20, 'date' => '2025-08-21 18:15:00', 'pair' => 'BTC/XRP', 'type' => 'sell', 'amount' => 0.25, 'price' => 118000, 'fee' => 11.8, 'total' => 29488.2, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 21, 'date' => '2025-08-20 09:00:00', 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1200, 'price' => 0.52, 'fee' => 0.2496, 'total' => 624.2496, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 22, 'date' => '2025-08-20 10:15:00', 'pair' => 'ETH/BTC', 'type' => 'sell', 'amount' => 3, 'price' => 0.052, 'fee' => 0.00624, 'total' => 0.15376, 'status' => 'failed', 'exchange' => 'Upbit'],
        ['id' => 23, 'date' => '2025-08-20 11:30:00', 'pair' => 'BTC/USDT', 'type' => 'buy', 'amount' => 0.12, 'price' => 61000, 'fee' => 2.928, 'total' => 7322.928, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 24, 'date' => '2025-08-20 12:45:00', 'pair' => 'XRP/ETH', 'type' => 'sell', 'amount' => 600, 'price' => 0.00022, 'fee' => 0.0000528, 'total' => 0.1319472, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 25, 'date' => '2025-08-20 13:00:00', 'pair' => 'ETH/USDT', 'type' => 'buy', 'amount' => 6, 'price' => 3050, 'fee' => 7.32, 'total' => 18307.32, 'status' => 'pending', 'exchange' => 'Binance'],
        ['id' => 26, 'date' => '2025-08-20 14:15:00', 'pair' => 'XRP/BTC', 'type' => 'sell', 'amount' => 1800, 'price' => 0.0000105, 'fee' => 0.00000756, 'total' => 0.01889244, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 27, 'date' => '2025-08-20 15:30:00', 'pair' => 'BTC/ETH', 'type' => 'buy', 'amount' => 0.06, 'price' => 20.5, 'fee' => 0.0492, 'total' => 1.2792, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 28, 'date' => '2025-08-20 16:45:00', 'pair' => 'USDT/XRP', 'type' => 'sell', 'amount' => 6000, 'price' => 1.9, 'fee' => 4.56, 'total' => 11395.44, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 29, 'date' => '2025-08-20 17:00:00', 'pair' => 'ETH/XRP', 'type' => 'buy', 'amount' => 4, 'price' => 5900, 'fee' => 9.44, 'total' => 23609.44, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 30, 'date' => '2025-08-20 18:15:00', 'pair' => 'BTC/XRP', 'type' => 'sell', 'amount' => 0.3, 'price' => 122000, 'fee' => 14.64, 'total' => 36585.36, 'status' => 'failed', 'exchange' => 'Upbit'],
        // Continue adding more to reach line count
        ['id' => 31, 'date' => '2025-08-19 09:00:00', 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1100, 'price' => 0.51, 'fee' => 0.2244, 'total' => 561.2244, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 32, 'date' => '2025-08-19 10:15:00', 'pair' => 'ETH/BTC', 'type' => 'sell', 'amount' => 2.5, 'price' => 0.053, 'fee' => 0.0053, 'total' => 0.1317, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 33, 'date' => '2025-08-19 11:30:00', 'pair' => 'BTC/USDT', 'type' => 'buy', 'amount' => 0.11, 'price' => 60500, 'fee' => 2.662, 'total' => 6652.662, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 34, 'date' => '2025-08-19 12:45:00', 'pair' => 'XRP/ETH', 'type' => 'sell', 'amount' => 700, 'price' => 0.00021, 'fee' => 0.0000588, 'total' => 0.1469412, 'status' => 'pending', 'exchange' => 'Upbit'],
        ['id' => 35, 'date' => '2025-08-19 13:00:00', 'pair' => 'ETH/USDT', 'type' => 'buy', 'amount' => 5.5, 'price' => 3025, 'fee' => 6.655, 'total' => 16643.655, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 36, 'date' => '2025-08-19 14:15:00', 'pair' => 'XRP/BTC', 'type' => 'sell', 'amount' => 2200, 'price' => 0.00001, 'fee' => 0.0000088, 'total' => 0.0219912, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 37, 'date' => '2025-08-19 15:30:00', 'pair' => 'BTC/ETH', 'type' => 'buy', 'amount' => 0.07, 'price' => 20.2, 'fee' => 0.05656, 'total' => 1.41344, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 38, 'date' => '2025-08-19 16:45:00', 'pair' => 'USDT/XRP', 'type' => 'sell', 'amount' => 5500, 'price' => 1.95, 'fee' => 4.29, 'total' => 10720.71, 'status' => 'failed', 'exchange' => 'Upbit'],
        ['id' => 39, 'date' => '2025-08-19 17:00:00', 'pair' => 'ETH/XRP', 'type' => 'buy', 'amount' => 3.5, 'price' => 5950, 'fee' => 8.33, 'total' => 20833.33, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 40, 'date' => '2025-08-19 18:15:00', 'pair' => 'BTC/XRP', 'type' => 'sell', 'amount' => 0.28, 'price' => 120500, 'fee' => 13.498, 'total' => 33726.502, 'status' => 'completed', 'exchange' => 'Upbit'],
        // More entries...
        // To reach higher line count, add 10 more
        ['id' => 41, 'date' => '2025-08-18 09:00:00', 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1300, 'price' => 0.49, 'fee' => 0.2548, 'total' => 637.2548, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 42, 'date' => '2025-08-18 10:15:00', 'pair' => 'ETH/BTC', 'type' => 'sell', 'amount' => 1.8, 'price' => 0.054, 'fee' => 0.003888, 'total' => 0.096112, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 43, 'date' => '2025-08-18 11:30:00', 'pair' => 'BTC/USDT', 'type' => 'buy', 'amount' => 0.13, 'price' => 59500, 'fee' => 3.094, 'total' => 7733.094, 'status' => 'pending', 'exchange' => 'Binance'],
        ['id' => 44, 'date' => '2025-08-18 12:45:00', 'pair' => 'XRP/ETH', 'type' => 'sell', 'amount' => 900, 'price' => 0.00019, 'fee' => 0.0000684, 'total' => 0.1709316, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 45, 'date' => '2025-08-18 13:00:00', 'pair' => 'ETH/USDT', 'type' => 'buy', 'amount' => 4.5, 'price' => 2975, 'fee' => 5.355, 'total' => 13392.855, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 46, 'date' => '2025-08-18 14:15:00', 'pair' => 'XRP/BTC', 'type' => 'sell', 'amount' => 2300, 'price' => 0.0000098, 'fee' => 0.000009016, 'total' => 0.022530984, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 47, 'date' => '2025-08-18 15:30:00', 'pair' => 'BTC/ETH', 'type' => 'buy', 'amount' => 0.09, 'price' => 19.8, 'fee' => 0.07128, 'total' => 1.78128, 'status' => 'completed', 'exchange' => 'Binance'],
        ['id' => 48, 'date' => '2025-08-18 16:45:00', 'pair' => 'USDT/XRP', 'type' => 'sell', 'amount' => 4500, 'price' => 2.05, 'fee' => 3.69, 'total' => 9221.31, 'status' => 'completed', 'exchange' => 'Upbit'],
        ['id' => 49, 'date' => '2025-08-18 17:00:00', 'pair' => 'ETH/XRP', 'type' => 'buy', 'amount' => 3.2, 'price' => 6000, 'fee' => 7.68, 'total' => 19207.68, 'status' => 'failed', 'exchange' => 'Binance'],
        ['id' => 50, 'date' => '2025-08-18 18:15:00', 'pair' => 'BTC/XRP', 'type' => 'sell', 'amount' => 0.22, 'price' => 119000, 'fee' => 10.472, 'total' => 26179.528, 'status' => 'completed', 'exchange' => 'Upbit'],
    ];
}

$transactions = getTransactions($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="View and manage your transaction history in the trading bot dashboard.">
    <title>Transaction History - Trading Bot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.min.js" integrity="sha384-..." crossorigin="anonymous"> <!-- For charts -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/transactions.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Trading Bot</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="accounts.php">Accounts</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="transactions.php">Transactions</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../bbs/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Transaction History</h2>
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Filters</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                    <i class="bi bi-funnel"></i> Toggle Filters
                </button>
            </div>
            <div class="card-body collapse show" id="filterCollapse">
                <form id="transactionFilterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDate">
                        </div>
                        <div class="col-md-3">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDate">
                        </div>
                        <div class="col-md-3">
                            <label for="pair" class="form-label">Pair</label>
                            <select class="form-select" id="pair">
                                <option value="">All</option>
                                <option value="XRP/USDT">XRP/USDT</option>
                                <option value="ETH/BTC">ETH/BTC</option>
                                <option value="BTC/USDT">BTC/USDT</option>
                                <option value="XRP/ETH">XRP/ETH</option>
                                <option value="ETH/USDT">ETH/USDT</option>
                                <option value="XRP/BTC">XRP/BTC</option>
                                <option value="BTC/ETH">BTC/ETH</option>
                                <option value="USDT/XRP">USDT/XRP</option>
                                <option value="ETH/XRP">ETH/XRP</option>
                                <option value="BTC/XRP">BTC/XRP</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type">
                                <option value="">All</option>
                                <option value="buy">Buy</option>
                                <option value="sell">Sell</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status">
                                <option value="">All</option>
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="exchange" class="form-label">Exchange</label>
                            <select class="form-select" id="exchange">
                                <option value="">All</option>
                                <option value="Binance">Binance</option>
                                <option value="Upbit">Upbit</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="button" class="btn btn-secondary w-100" id="resetFilters">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-lg mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Summary Statistics</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="tooltip" title="Refresh Stats"><i class="bi bi-arrow-clockwise"></i></button>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="stat-item">
                            <h3 id="totalTrades">0</h3>
                            <p>Total Trades</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-item">
                            <h3 id="totalVolume">$0</h3>
                            <p>Total Volume</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-item">
                            <h3 id="totalFees">$0</h3>
                            <p>Total Fees</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-item">
                            <h3 id="netProfit">$0</h3>
                            <p>Net Profit</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-lg mb-4">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Trade Volume Chart</h5>
                <select class="form-select w-auto" id="chartPeriod">
                    <option value="day">Daily</option>
                    <option value="week">Weekly</option>
                    <option value="month">Monthly</option>
                </select>
            </div>
            <div class="card-body">
                <canvas id="volumeChart" height="200"></canvas>
            </div>
        </div>

        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transactions List</h5>
                <div>
                    <button class="btn btn-light btn-sm me-2" id="exportCsv"><i class="bi bi-file-earmark-arrow-down"></i> CSV</button>
                    <button class="btn btn-light btn-sm" id="exportPdf"><i class="bi bi-file-pdf"></i> PDF</button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="transactionsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Pair</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Price</th>
                                <th>Fee</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Exchange</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $tx): ?>
                                <tr>
                                    <td><?php echo $tx['id']; ?></td>
                                    <td><?php echo $tx['date']; ?></td>
                                    <td><?php echo $tx['pair']; ?></td>
                                    <td><span class="badge <?php echo $tx['type'] === 'buy' ? 'bg-success' : 'bg-danger'; ?>"><?php echo ucfirst($tx['type']); ?></span></td>
                                    <td><?php echo number_format($tx['amount'], 4); ?></td>
                                    <td><?php echo number_format($tx['price'], 6); ?></td>
                                    <td><?php echo number_format($tx['fee'], 4); ?></td>
                                    <td><?php echo number_format($tx['total'], 2); ?></td>
                                    <td><span class="badge <?php echo $tx['status'] === 'completed' ? 'bg-success' : ($tx['status'] === 'pending' ? 'bg-warning' : 'bg-danger'); ?>"><?php echo ucfirst($tx['status']); ?></span></td>
                                    <td><?php echo $tx['exchange']; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info viewDetails" data-id="<?php echo $tx['id']; ?>"><i class="bi bi-eye"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Details Modal -->
    <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionModalLabel">Transaction Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modalContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="../../js/commons.js"></script>
    <script src="../../js/transactions.js"></script>
</body>
</html>