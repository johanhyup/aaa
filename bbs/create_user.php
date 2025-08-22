<?php
// bot/bbs/create_user.php
// Simple user creation script

// Database configuration
$host = 'localhost';
$dbname = 'trading_bot';
$username = 'root';

// 일반적인 MySQL root 비밀번호들을 순차적으로 시도
$possible_passwords = ['Whgksguq1!', 'root', 'password', 'mysql', '123456', 'admin'];
$pdo = null;
$connected = false;

foreach ($possible_passwords as $pwd) {
    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $pwd);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>✅ MySQL 연결 성공! 비밀번호: '" . ($pwd === '' ? '(빈 비밀번호)' : $pwd) . "'</p>";
        $password = $pwd;
        $connected = true;
        break;
    } catch (PDOException $e) {
        continue;
    }
}

if (!$connected) {
    echo "<h2>❌ MySQL 연결 실패</h2>";
    echo "<p style='color: red;'>모든 일반적인 비밀번호를 시도했지만 연결할 수 없습니다.</p>";
    echo "<p><strong>해결 방법:</strong></p>";
    echo "<ul>";
    echo "<li>MySQL root 비밀번호를 확인하세요</li>";
    echo "<li>XAMPP Control Panel에서 MySQL Admin을 클릭해보세요</li>";
    echo "<li>또는 다음 명령어로 비밀번호를 재설정하세요:</li>";
    echo "<li><code>C:\\tools\\mysql\\current\\bin\\mysql.exe -u root -p</code></li>";
    echo "</ul>";
    exit;
}

try {
    // 먼저 데이터베이스 생성
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE $dbname");
    echo "<p style='color: blue;'>📊 데이터베이스 '$dbname' 생성/선택 완료</p>";
    
    // 테이블이 존재하는지 확인하고 없으면 생성
    $table_check = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($table_check->rowCount() == 0) {
        // users 테이블 생성
        $create_users_table = "
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            full_name VARCHAR(255),
            bio TEXT,
            profile_picture VARCHAR(255) DEFAULT '/assets/default-avatar.png',
            date_of_birth DATE,
            gender ENUM('male', 'female', 'other', 'prefer_not_to_say') DEFAULT 'prefer_not_to_say',
            phone_number VARCHAR(50),
            address VARCHAR(255),
            city VARCHAR(100),
            state VARCHAR(100),
            zip_code VARCHAR(20),
            country VARCHAR(100),
            language VARCHAR(50) DEFAULT 'English',
            timezone VARCHAR(50) DEFAULT 'UTC',
            website VARCHAR(255),
            social_links JSON,
            occupation VARCHAR(100),
            interests TEXT,
            favorite_quote TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            remember_token VARCHAR(255),
            remember_expires TIMESTAMP,
            INDEX idx_username (username),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($create_users_table);
        echo "<p style='color: blue;'>🔧 users 테이블 생성 완료</p>";
    }
    
    // Connect to specific database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // User data to create
    $new_username = 'jkcorp';
    $new_password = '1234';
    $new_email = 'jkcorp5005@example.com';
    
    // Hash the password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Check if user already exists
    $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check_stmt->execute([$new_username, $new_email]);
    
    if ($check_stmt->rowCount() > 0) {
        echo "<h2>사용자 생성 결과</h2>";
        echo "<p style='color: orange;'>⚠️ 사용자가 이미 존재합니다: " . htmlspecialchars($new_username) . "</p>";
    } else {
        // Insert new user
        $stmt = $pdo->prepare("
            INSERT INTO users (username, password, email, full_name, created_at) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        
        $result = $stmt->execute([
            $new_username,
            $hashed_password,
            $new_email,
            'JK Corporation User'
        ]);
        
        if ($result) {
            $user_id = $pdo->lastInsertId();
            echo "<h2>✅ 사용자 생성 성공!</h2>";
            echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
            echo "<p><strong>사용자 ID:</strong> " . $user_id . "</p>";
            echo "<p><strong>사용자명:</strong> " . htmlspecialchars($new_username) . "</p>";
            echo "<p><strong>이메일:</strong> " . htmlspecialchars($new_email) . "</p>";
            echo "<p><strong>비밀번호:</strong> " . htmlspecialchars($new_password) . " (로그인용)</p>";
            echo "</div>";
        } else {
            echo "<p style='color: red;'>❌ 사용자 생성에 실패했습니다.</p>";
        }
    }
    
    // Show all users
    echo "<h3>현재 등록된 사용자 목록</h3>";
    $users_stmt = $pdo->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
    $users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($users) {
        echo "<table style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr style='background: #f5f5f5;'>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>ID</th>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>사용자명</th>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>이메일</th>";
        echo "<th style='border: 1px solid #ddd; padding: 8px;'>생성일</th>";
        echo "</tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $user['id'] . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($user['username']) . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($user['email']) . "</td>";
            echo "<td style='border: 1px solid #ddd; padding: 8px;'>" . $user['created_at'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>등록된 사용자가 없습니다.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>❌ 데이터베이스 오류</h2>";
    echo "<p style='color: red;'>오류: " . $e->getMessage() . "</p>";
    echo "<p><strong>해결 방법:</strong></p>";
    echo "<ul>";
    echo "<li>MySQL 서버가 실행 중인지 확인</li>";
    echo "<li>데이터베이스 'trading_bot'이 존재하는지 확인</li>";
    echo "<li>MySQL 계정 정보가 올바른지 확인</li>";
    echo "<li>먼저 1.sql 파일을 실행해서 데이터베이스와 테이블을 생성</li>";
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>사용자 생성</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2, h3 { color: #333; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .warning { color: #ffc107; }
        .info { background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Trading Bot - 사용자 생성 도구</h1>
    <div class="info">
        <p><strong>참고:</strong> 이 파일은 개발/테스트용입니다.</p>
        <p>실제 운영환경에서는 보안상의 이유로 사용하지 마세요.</p>
    </div>
    
    <hr>
    <p><a href="login.php">← 로그인 페이지로 돌아가기</a></p>
</body>
</html>
