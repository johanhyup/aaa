<?php
// 사용자 비밀번호 재설정
$host = 'localhost';
$dbname = 'trading_bot';
$username = 'root';
$password = 'Whgksguq1!';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // jkcorp5005의 비밀번호를 1234로 재설정
    $new_password = '1234';
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'jkcorp5005'");
    $result = $stmt->execute([$hashed_password]);
    
    if ($result) {
        echo "<h2>✅ 비밀번호 재설정 완료</h2>";
        echo "<p><strong>사용자:</strong> jkcorp5005</p>";
        echo "<p><strong>새 비밀번호:</strong> 1234</p>";
        echo "<p><strong>새 해시:</strong> " . substr($hashed_password, 0, 60) . "...</p>";
        
        // 검증 테스트
        $verify = password_verify('1234', $hashed_password);
        echo "<p><strong>검증 테스트:</strong> " . ($verify ? "✅ 성공" : "❌ 실패") . "</p>";
        
        // 데이터베이스에서 다시 확인
        $check_stmt = $pdo->prepare("SELECT password FROM users WHERE username = 'jkcorp5005'");
        $check_stmt->execute();
        $stored_hash = $check_stmt->fetchColumn();
        
        $verify_stored = password_verify('1234', $stored_hash);
        echo "<p><strong>DB 저장된 해시 검증:</strong> " . ($verify_stored ? "✅ 성공" : "❌ 실패") . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ 비밀번호 업데이트 실패</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>오류: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>비밀번호 재설정</title>
</head>
<body>
    <h1>비밀번호 재설정</h1>
    <p><a href="login.php">← 로그인 페이지로</a></p>
    <p><a href="test_password.php">← 비밀번호 테스트로</a></p>
</body>
</html>
