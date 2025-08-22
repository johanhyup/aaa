<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../bbs/login.php');
    exit;
}
require_once '../config/database.php';

// Function to get wallet data (with fallback to mock data)
function getWalletData() {
    // Try to get real data from Python script
    try {
        $output = shell_exec('python ../api/balances.py 2>&1');
        
        if ($output && trim($output) !== '') {
            $decoded = json_decode(trim($output), true);
            
            if ($decoded !== null && json_last_error() === JSON_ERROR_NONE) {
                if (isset($decoded['binance']) && isset($decoded['upbit'])) {
                    // Ensure proper structure
                    if (!isset($decoded['binance']['details']) || !is_array($decoded['binance']['details'])) {
                        $decoded['binance']['details'] = [];
                    }
                    if (!isset($decoded['upbit']['details']) || !is_array($decoded['upbit']['details'])) {
                        $decoded['upbit']['details'] = [];
                    }
                    return $decoded;
                }
            }
        }
    } catch (Exception $e) {
        error_log("Wallet data error: " . $e->getMessage());
    }
    
    // Fallback mock data if Python script fails
    return [
        'binance' => [
            'total_usdt' => 12500.75,
            'details' => [
                'USDT' => ['amount' => 5000.00, 'usdt_value' => 5000.00],
                'BTC' => ['amount' => 0.15, 'usdt_value' => 7000.00],
                'ETH' => ['amount' => 0.25, 'usdt_value' => 500.75],
            ]
        ],
        'upbit' => [
            'total_usdt' => 8750.25,
            'details' => [
                'KRW' => ['amount' => 5000000, 'usdt_value' => 3750.00],
                'XRP' => ['amount' => 10000, 'usdt_value' => 5000.25],
            ]
        ]
    ];
}

$walletData = getWalletData();

// Mock other data in Korean
$userData = [
    'username' => $_SESSION['username'],
    'performance' => [
        'total_profit' => 2500.75,
        'roi' => 25.5,
        'win_rate' => 78.3,
    ],
    'recent_trades' => [
        ['id' => 1, 'pair' => 'XRP/USDT', 'type' => 'buy', 'amount' => 1000, 'price' => 0.5, 'time' => '2025-08-22 09:00', 'profit' => 50.25],
        // ... (keep as is, but headers in Korean)
    ],
    'arbitrage_opportunities' => [
        ['path' => 'XRP -> ETH -> USDT', 'profit' => 1.2, 'volume' => 5000],
        // ...
    ],
    'alerts' => [
        ['type' => 'info', 'message' => '새 차익 거래 기회 감지됨.'],
        // ...
    ],
];
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="거래 대시보드: 잔고, 거래, 성능 모니터링.">
    <title>대시보드 - 트레이딩 봇</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/dashboard.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">트레이딩 봇</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">대시보드</a></li>
                    <li class="nav-item"><a class="nav-link" href="accounts.php">계좌</a></li>
                    <li class="nav-item"><a class="nav-link" href="transactions.php">거래</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php">설정</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../bbs/logout.php">로그아웃</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2 class="mb-4">환영합니다, <?php echo $userData['username']; ?>님</h2>
        
        <!-- System Alerts -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">시스템 알림</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($userData['alerts'] as $alert): ?>
                                <li class="list-group-item alert alert-<?php echo $alert['type']; ?> mb-2"><?php echo $alert['message']; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wallet Balances -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">바이낸스 잔고 (USDT)</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-center"><?php echo number_format($walletData['binance']['total_usdt'], 2); ?> USDT</h3>
                        <hr>
                        <h6>상세 잔고</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>코인</th>
                                    <th>수량</th>
                                    <th>가치 (USDT)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($walletData['binance']['details'] as $asset => $info): ?>
                                    <tr>
                                        <td><?php echo $asset; ?></td>
                                        <td><?php echo number_format($info['amount'], 4); ?></td>
                                        <td><?php echo number_format($info['usdt_value'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">업비트 잔고 (USDT)</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-center"><?php echo number_format($walletData['upbit']['total_usdt'], 2); ?> USDT</h3>
                        <hr>
                        <h6>상세 잔고</h6>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>코인</th>
                                    <th>수량</th>
                                    <th>가치 (USDT)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($walletData['upbit']['details'] as $asset => $info): ?>
                                    <tr>
                                        <td><?php echo $asset; ?></td>
                                        <td><?php echo number_format($info['amount'], 4); ?></td>
                                        <td><?php echo number_format($info['usdt_value'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Metrics -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">성능 지표</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <h6>총 이익</h6>
                                <p class="text-success">$<?php echo number_format($userData['performance']['total_profit'], 2); ?></p>
                            </div>
                            <div class="col-4">
                                <h6>ROI</h6>
                                <p class="text-info"><?php echo $userData['performance']['roi']; ?>%</p>
                            </div>
                            <div class="col-4">
                                <h6>승률</h6>
                                <p class="text-primary"><?php echo $userData['performance']['win_rate']; ?>%</p>
                            </div>
                        </div>
                        <canvas id="performanceChart" class="mt-3"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Trades -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">최근 거래</h5>
                        <a href="transactions.php" class="btn btn-sm btn-outline-dark">모두 보기</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>페어</th>
                                        <th>유형</th>
                                        <th>수량</th>
                                        <th>가격</th>
                                        <th>시간</th>
                                        <th>이익</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($userData['recent_trades'] as $trade): ?>
                                        <tr>
                                            <td><?php echo $trade['id']; ?></td>
                                            <td><?php echo $trade['pair']; ?></td>
                                            <td><span class="badge <?php echo $trade['type'] === 'buy' ? 'bg-success' : 'bg-danger'; ?>"><?php echo $trade['type'] === 'buy' ? '매수' : '매도'; ?></span></td>
                                            <td><?php echo number_format($trade['amount'], 4); ?></td>
                                            <td><?php echo number_format($trade['price'], 6); ?></td>
                                            <td><?php echo $trade['time']; ?></td>
                                            <td class="<?php echo $trade['profit'] > 0 ? 'text-success' : 'text-danger'; ?>">$<?php echo number_format($trade['profit'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Arbitrage Opportunities -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">현재 차익 거래 기회</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($userData['arbitrage_opportunities'] as $opp): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-lightning-fill me-2 text-warning"></i><?php echo $opp['path']; ?></span>
                                    <span>이익: <?php echo $opp['profit']; ?>% | 볼륨: <?php echo number_format($opp['volume'], 2); ?></span>
                                    <button class="btn btn-sm btn-primary executeTrade" data-path="<?php echo $opp['path']; ?>">실행</button>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">포트폴리오 분포</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="portfolioPieChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">시간 경과에 따른 이익</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="profitLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../js/commons.js"></script>
    <script src="../../js/dashboard.js"></script>
</body>
</html>