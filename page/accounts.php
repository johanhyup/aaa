
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../bbs/login.php');
    exit;
}
require_once '../config/database.php';

// Function to fetch user accounts (mocked with more data)
function getUserAccounts($userId) {
    // In real, query DB
    return [
        [
            'id' => 1,
            'exchange' => 'Binance',
            'api_key' => '****************',
            'secret' => '****************',
            'status' => 'active',
            'connected_since' => '2025-01-01',
            'last_activity' => '2025-08-22 10:00:00',
            'permissions' => ['trade', 'withdraw'],
            'balance' => ['USDT' => 5000, 'BTC' => 0.1]
        ],
        [
            'id' => 2,
            'exchange' => 'Upbit',
            'api_key' => '****************',
            'secret' => '****************',
            'status' => 'active',
            'connected_since' => '2025-02-15',
            'last_activity' => '2025-08-22 11:30:00',
            'permissions' => ['trade'],
            'balance' => ['KRW' => 10000000, 'XRP' => 10000]
        ],
        // Add more mock accounts for length
        [
            'id' => 3,
            'exchange' => 'Binance Futures',
            'api_key' => '****************',
            'secret' => '****************',
            'status' => 'pending',
            'connected_since' => '2025-03-20',
            'last_activity' => '2025-08-21 09:45:00',
            'permissions' => ['trade', 'margin'],
            'balance' => ['USDT' => 2000, 'ETH' => 1]
        ],
        [
            'id' => 4,
            'exchange' => 'Upbit Spot',
            'api_key' => '****************',
            'secret' => '****************',
            'status' => 'inactive',
            'connected_since' => '2025-04-10',
            'last_activity' => '2025-08-20 14:20:00',
            'permissions' => ['trade'],
            'balance' => ['KRW' => 5000000, 'BTC' => 0.05]
        ],
        [
            'id' => 5,
            'exchange' => 'Binance US',
            'api_key' => '****************',
            'secret' => '****************',
            'status' => 'active',
            'connected_since' => '2025-05-05',
            'last_activity' => '2025-08-22 15:00:00',
            'permissions' => ['trade', 'withdraw'],
            'balance' => ['USD' => 3000, 'XRP' => 5000]
        ],
    ];
}

$userAccounts = getUserAccounts($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Manage your connected exchange accounts and API keys.">
    <title>Accounts - Trading Bot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/accounts.css">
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
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="accounts.php">Accounts</a></li>
                    <li class="nav-item"><a class="nav-link" href="transactions.php">Transactions</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../bbs/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Your Connected Accounts</h2>
        <div class="card shadow-lg mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Account List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addAccountModal"><i class="bi bi-plus-circle"></i> Add Account</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="accountsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Exchange</th>
                                <th>API Key</th>
                                <th>Status</th>
                                <th>Connected Since</th>
                                <th>Last Activity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userAccounts as $account): ?>
                                <tr>
                                    <td><?php echo $account['id']; ?></td>
                                    <td><?php echo $account['exchange']; ?></td>
                                    <td><?php echo $account['api_key']; ?></td>
                                    <td><span class="badge <?php echo $account['status'] === 'active' ? 'bg-success' : ($account['status'] === 'pending' ? 'bg-warning' : 'bg-danger'); ?>"><?php echo ucfirst($account['status']); ?></span></td>
                                    <td><?php echo $account['connected_since']; ?></td>
                                    <td><?php echo $account['last_activity']; ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info viewAccount" data-id="<?php echo $account['id']; ?>"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-warning editAccount" data-id="<?php echo $account['id']; ?>"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-danger deleteAccount" data-id="<?php echo $account['id']; ?>"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Account Permissions</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item">Trade: Enabled</li>
                            <li class="list-group-item">Withdraw: Restricted</li>
                            <li class="list-group-item">Margin: Enabled for Futures</li>
                            // Add more
                            <li class="list-group-item">API Rate Limit: 1200/min</li>
                            <li class="list-group-item">Two-Factor Auth: Required</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Security Tips</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item">Use read-only API keys where possible.</li>
                            <li class="list-group-item">Enable IP whitelisting on exchanges.</li>
                            <li class="list-group-item">Regularly rotate API keys.</li>
                            // More
                            <li class="list-group-item">Monitor for unusual activity.</li>
                            <li class="list-group-item">Use hardware wallets for large balances.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-lg">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Account Balances Overview</h5>
            </div>
            <div class="card-body">
                <canvas id="balanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Add Account Modal -->
    <div class="modal fade" id="addAccountModal" tabindex="-1" aria-labelledby="addAccountLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAccountLabel">Add New Exchange Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addAccountForm">
                        <div class="mb-3">
                            <label for="exchange" class="form-label">Exchange</label>
                            <select class="form-select" id="exchange" required>
                                <option value="">Select Exchange</option>
                                <option value="Binance">Binance</option>
                                <option value="Upbit">Upbit</option>
                                <option value="Binance Futures">Binance Futures</option>
                                <option value="Upbit Spot">Upbit Spot</option>
                                <option value="Binance US">Binance US</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="apiKey" class="form-label">API Key</label>
                            <input type="text" class="form-control" id="apiKey" required>
                        </div>
                        <div class="mb-3">
                            <label for="secret" class="form-label">Secret</label>
                            <input type="password" class="form-control" id="secret" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="enableWithdraw">
                            <label class="form-check-label" for="enableWithdraw">Enable Withdrawals</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveAccount">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- View Account Modal -->
    <div class="modal fade" id="viewAccountModal" tabindex="-1" aria-labelledby="viewAccountLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewAccountLabel">Account Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="accountDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/commons.js"></script>
    <script src="../../js/accounts.js"></script>
</body>
</html>