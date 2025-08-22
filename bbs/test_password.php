<?php
// 비밀번호 테스트 파일
// Database configuration
$host = 'localhost';
$dbname = 'trading_bot';
$username = 'root';
$password = 'Whgksguq1!'; // 올바른 MySQL 비밀번호로 변경

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // jkcorp5005 사용자 정보 가져오기
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute(['jkcorp5005']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "<h2>사용자 정보</h2>";
        echo "<p><strong>ID:</strong> " . $user['id'] . "</p>";
        echo "<p><strong>사용자명:</strong> " . $user['username'] . "</p>";
        echo "<p><strong>저장된 해시:</strong> " . substr($user['password'], 0, 50) . "...</p>";
        
        echo "<h3>비밀번호 테스트</h3>";
        
        // 여러 비밀번호들을 테스트
        $test_passwords = ['1234', 'jkcorp5005', 'password', ''];
        
        foreach ($test_passwords as $test_pwd) {
            $is_valid = password_verify($test_pwd, $user['password']);
            $status = $is_valid ? "✅ 성공" : "❌ 실패";
            echo "<p><strong>비밀번호 '$test_pwd':</strong> $status</p>";
        }
        
        // 새로운 해시 생성 테스트
        echo "<h3>새로운 해시 생성 테스트</h3>";
        $new_hash = password_hash('1234', PASSWORD_DEFAULT);
        echo "<p><strong>새 해시:</strong> " . substr($new_hash, 0, 50) . "...</p>";
        $verify_new = password_verify('1234', $new_hash);
        echo "<p><strong>새 해시 검증:</strong> " . ($verify_new ? "✅ 성공" : "❌ 실패") . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ 사용자 'jkcorp5005'를 찾을 수 없습니다.</p>";
        
        // 모든 사용자 표시
        $all_users = $pdo->query("SELECT username FROM users");
        echo "<h3>등록된 사용자:</h3>";
        while ($row = $all_users->fetch()) {
            echo "<p>- " . $row['username'] . "</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>데이터베이스 오류: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>비밀번호 테스트</title>
</head>
<body>
    <h1>비밀번호 검증 테스트</h1>
    <p><a href="login.php">← 로그인 페이지로</a></p>
    <p><a href="create_user.php">← 사용자 생성 페이지로</a></p>
</body>
</html>
