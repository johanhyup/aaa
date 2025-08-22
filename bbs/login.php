// bot/bbs/login.php
<?php
session_start();
require_once '../config/database.php';

// Function to generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Function to validate CSRF token
function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error = "Invalid CSRF token. Please try again.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']) ? true : false;

        if (empty($username) || empty($password)) {
            $error = "Username and password are required.";
        } else {
            try {
                $pdo = Database::getInstance();
                $stmt = $pdo->prepare("SELECT id, username, password, email, created_at FROM users WHERE username = :username LIMIT 1");
                $stmt->execute(['username' => $username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['last_activity'] = time();

                    if ($remember) {
                        // Set a remember me cookie for 30 days
                        $token = bin2hex(random_bytes(64));
                        $expires = time() + (86400 * 30);
                        setcookie('remember_token', $token, $expires, '/', '', true, true);

                        // Store token in database
                        $stmt = $pdo->prepare("UPDATE users SET remember_token = :token, remember_expires = :expires WHERE id = :id");
                        $stmt->execute([
                            'token' => hash('sha256', $token),
                            'expires' => date('Y-m-d H:i:s', $expires),
                            'id' => $user['id']
                        ]);
                    }

                    header('Location: ../page/dashboard.php');
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Check for remember me cookie on page load
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    try {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT id, username, email, remember_expires FROM users WHERE remember_token = :token LIMIT 1");
        $stmt->execute(['token' => hash('sha256', $_COOKIE['remember_token'])]);
        $user = $stmt->fetch();

        if ($user && strtotime($user['remember_expires']) > time()) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['last_activity'] = time();
            header('Location: ../page/dashboard.php');
            exit;
        } else {
            // Invalid or expired token, clear cookie
            setcookie('remember_token', '', time() - 3600, '/', '', true, true);
        }
    } catch (PDOException $e) {
        // Silent error for security
    }
}

$csrf_token = generate_csrf_token();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Secure login to your advanced trading bot dashboard.">
    <meta name="keywords" content="trading bot, login, cryptocurrency, arbitrage">
    <meta name="author" content="xAI Trading Bot">
    <title>Secure Login - Trading Bot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="login.css">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <!-- Preload assets for better performance -->
    <link rel="preload" href="login.js" as="script">
</head>
<body class="bg-gradient-primary">
    <div class="container-fluid">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Welcome Back to Trading Bot!</h1>
                                        <p class="mb-4 text-muted">Enter your credentials to access your personalized dashboard for advanced arbitrage trading.</p>
                                    </div>
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php endif; ?>
                                    <form id="loginForm" method="POST" class="user" novalidate>
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                                        <div class="form-group mb-3 position-relative">
                                            <label for="username" class="form-label visually-hidden">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="bi bi-person-fill"></i></span>
                                                <input type="text" class="form-control form-control-user" id="username" name="username" placeholder="Enter Username..." required aria-describedby="usernameHelp" autocomplete="username" autofocus>
                                            </div>
                                            <div id="usernameHelp" class="form-text text-muted small">Your unique username for the platform.</div>
                                            <div class="invalid-feedback">Please enter a valid username.</div>
                                        </div>
                                        <div class="form-group mb-3 position-relative">
                                            <label for="password" class="form-label visually-hidden">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-0"><i class="bi bi-lock-fill"></i></span>
                                                <input type="password" class="form-control form-control-user" id="password" name="password" placeholder="Password" required aria-describedby="passwordHelp" autocomplete="current-password">
                                                <button type="button" class="btn btn-outline-secondary border-0 toggle-password" aria-label="Toggle password visibility"><i class="bi bi-eye-fill"></i></button>
                                            </div>
                                            <div id="passwordHelp" class="form-text text-muted small">Passwords are securely hashed and never stored in plain text.</div>
                                            <div class="invalid-feedback">Please enter your password.</div>
                                        </div>
                                        <div class="form-group mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                                <label class="form-check-label text-muted small" for="remember">Remember Me</label>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block shadow-sm">
                                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                            Login Securely
                                        </button>
                                    </form>
                                    <hr class="my-4">
                                    <div class="text-center">
                                        <a class="small text-muted" href="forgot-password.php">Forgot Password?</a>
                                    </div>
                                    <div class="text-center">
                                        <a class="small text-muted" href="register.php">Create an Account!</a>
                                    </div>
                                    <hr class="my-4">
                                    <div class="text-center">
                                        <p class="small text-muted mb-2">Or login with:</p>
                                        <div class="d-flex justify-content-center gap-3">
                                            <button class="btn btn-outline-primary btn-social" aria-label="Login with Google"><i class="bi bi-google"></i></button>
                                            <button class="btn btn-outline-info btn-social" aria-label="Login with Twitter"><i class="bi bi-twitter-x"></i></button>
                                            <button class="btn btn-outline-dark btn-social" aria-label="Login with GitHub"><i class="bi bi-github"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="text-center py-3 text-muted small">
                    <p>&copy; <?php echo date('Y'); ?> Trading Bot by xAI. All rights reserved.</p>
                    <p>Secure and privacy-focused platform for cryptocurrency trading.</p>
                </footer>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="login.js"></script>
</body>
</html>