
<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'trading_bot');
define('DB_USER', 'root');
define('DB_PASS', 'Whgksguq1!');
define('DB_CHARSET', 'utf8mb4');

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];
        
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }

    // Prevent cloning
    private function __clone() {}

    // Prevent unserializing
    public function __wakeup() {
        throw new Exception('Cannot unserialize a singleton');
    }

    // Helper method to execute query
    public static function query($sql, $params = []) {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Helper to fetch all rows
    public static function fetchAll($sql, $params = []) {
        return self::query($sql, $params)->fetchAll();
    }

    // Helper to fetch one row
    public static function fetch($sql, $params = []) {
        return self::query($sql, $params)->fetch();
    }

    // Helper to insert and get ID
    public static function insert($sql, $params = []) {
        self::query($sql, $params);
        return self::getInstance()->lastInsertId();
    }

    // Encryption key (in real, store securely, e.g., env var)
    private static $encryptionKey = 'your_secure_key_here_32_bytes_long';

    // Encrypt data (for API keys, etc.)
    public static function encrypt($data) {
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', self::$encryptionKey, 0, $iv);
        return base64_encode($iv . $encrypted);
    }

    // Decrypt data
    public static function decrypt($encryptedData) {
        $data = base64_decode($encryptedData);
        $iv = substr($data, 0, 16);
        $encrypted = substr($data, 16);
        return openssl_decrypt($encrypted, 'aes-256-cbc', self::$encryptionKey, 0, $iv);
    }

    // Hash password
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    // Verify password
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    // Generate CSRF token
    public static function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Validate CSRF token
    public static function validateCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Log activity
    public static function logActivity($userId, $type, $details) {
        $sql = "INSERT INTO logs (user_id, type, details) VALUES (?, ?, ?)";
        self::query($sql, [$userId, $type, json_encode($details)]);
    }

    // Get user settings (example)
    public static function getSettings($userId) {
        $sql = "SELECT settings FROM user_settings WHERE user_id = ?";
        $row = self::fetch($sql, [$userId]);
        return $row ? json_decode($row['settings'], true) : [];
    }

    // Update user settings
    public static function updateSettings($userId, $settings) {
        $sql = "INSERT INTO user_settings (user_id, settings) VALUES (?, ?) ON DUPLICATE KEY UPDATE settings = ?";
        self::query($sql, [$userId, json_encode($settings), json_encode($settings)]);
    }

    // More helper methods can be added as needed
}
?>