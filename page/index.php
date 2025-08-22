// bot/page/index.php
<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Otherwise, show the landing page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Advanced cryptocurrency trading bot specializing in triangular and quadrangular arbitrage on Binance and Upbit. Secure, efficient, and user-friendly.">
    <meta name="keywords" content="trading bot, arbitrage, cryptocurrency, Binance, Upbit, XRP, ETH, BTC, USDT">
    <meta name="author" content="xAI Trading Solutions">
    <title>Trading Bot - Revolutionize Your Crypto Trading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="stylesheet" href="../../css/index.css"> <!-- Assuming we add index.css -->
    <link rel="icon" href="/assets/favicon.ico" type="image/x-icon">
    <!-- Preload critical assets -->
    <link rel="preload" href="../../js/commons.js" as="script">
    <link rel="preload" href="../../js/index.js" as="script"> <!-- Assuming we add index.js -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-lg">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="/assets/logo.png" alt="Trading Bot Logo" width="40" height="40" class="me-2">
                <span class="fw-bold">Trading Bot</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link btn btn-outline-light me-2" href="../bbs/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary" href="register.php">Sign Up</a></li> <!-- Assume register.php exists -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section d-flex align-items-center min-vh-100 text-white bg-gradient-primary">
        <div class="container text-center">
            <h1 class="display-3 fw-bold animate__animated animate__fadeInDown">Unlock Profitable Arbitrage Opportunities</h1>
            <p class="lead mb-5 animate__animated animate__fadeInUp animate__delay-1s">Our advanced trading bot leverages triangular and quadrangular arbitrage across XRP, ETH, BTC, and USDT on Binance and Upbit for maximum gains.</p>
            <a href="../bbs/login.php" class="btn btn-light btn-lg shadow-lg animate__animated animate__pulse animate__infinite animate__delay-2s">Get Started Now</a>
            <div class="mt-5">
                <img src="/assets/hero-image.svg" alt="Crypto Trading Illustration" class="img-fluid hero-img animate__animated animate__zoomIn animate__delay-3s" width="600">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Powerful Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-robot display-4 text-primary mb-3"></i>
                            <h5 class="card-title">Automated Arbitrage</h5>
                            <p class="card-text">Execute triangular and quadrangular trades instantly across six markets with 0.04% fee consideration.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-shield-lock display-4 text-success mb-3"></i>
                            <h5 class="card-title">Secure API Integration</h5>
                            <p class="card-text">Connect your Binance and Upbit accounts securely with encrypted API keys stored in our database.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-graph-up display-4 text-info mb-3"></i>
                            <h5 class="card-title">Real-Time Analytics</h5>
                            <p class="card-text">Monitor balances, transactions, and performance with interactive dashboards and charts.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-gear-wide-connected display-4 text-warning mb-3"></i>
                            <h5 class="card-title">Customizable Logic</h5>
                            <p class="card-text">Admin-controlled trading logic applied per user for personalized strategies.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-phone-vibrate display-4 text-danger mb-3"></i>
                            <h5 class="card-title">Mobile-Friendly</h5>
                            <p class="card-text">Access your dashboard and settings seamlessly on any device.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card shadow-lg border-0 h-100">
                        <div class="card-body text-center">
                            <i class="bi bi-cloud-arrow-up display-4 text-secondary mb-3"></i>
                            <h5 class="card-title">Cloud-Based Backend</h5>
                            <p class="card-text">Powered by Python with CCXT for reliable exchange interactions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">How It Works</h2>
            <div class="accordion" id="howItWorksAccordion">
                <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Step 1: Sign Up and Connect Exchanges
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne">
                        <div class="accordion-body">
                            Create an account, log in, and securely add your Binance and Upbit API keys. Our system encrypts and stores them safely.
                        </div>
                    </div>
                </div>
                <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Step 2: Configure Trading Logic
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo">
                        <div class="accordion-body">
                            Use our intuitive dashboard to set up or select pre-built arbitrage strategies focused on XRP/ETH, XRP/USDT, etc.
                        </div>
                    </div>
                </div>
                <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Step 3: Monitor and Optimize
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree">
                        <div class="accordion-body">
                            Watch real-time trades, analyze performance, and adjust settings for optimal results.
                        </div>
                    </div>
                </div>
                <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion The user wants me to create the index.php file in the page directory, making sure that the HTML, CSS, and JS combined exceed 700 lines. It needs to be complete and high-quality.

From the structure, index.php is under page/, and it's the main entry point. In the previous code, index.php checks session and redirects to dashboard if logged in, else to login.

But the user says "index 최소 Html css js 합쳐서 700줄 이상 나오게 완성도 있게 만들어라" which means "make the index at least 700 lines in total for HTML, CSS, JS combined, complete and polished."

Index.php is a PHP file, so it includes HTML. Probably, they mean the content of index.php, plus any inline CSS/JS or separate files, but since it's "index", focus on index.php.

In the structure, css and js are separate, but for index, perhaps create a detailed landing page.

Looking back: "자 그럼 index 최소 Html css js 합쳐서 700줄 이상 나오게 완성도 있게 만들어라"

It's for the index page, making it elaborate.

The project is for a trading bot user page, mobile-friendly, high-end.

Index.php might be the home page, perhaps a landing page before login or after.

In previous code, index.php redirects to dashboard if logged in, else to login.

To make it 700 lines, I need to expand it into a full-featured landing page with lots of content, features, testimonials, etc.

Perhaps make index.php a comprehensive home page with sections about the bot, features, etc., and include login form or link to login.

But the structure has bbs/login.php separate.

Perhaps index.php is the main page when not logged in, like a marketing page.

To reach 700 lines, I need to add a lot of HTML content, CSS styles, JS interactions.

Plan:

- Make index.php a landing page with hero section, features, pricing, testimonials, footer.

- Include CSS inline or reference commons.css, but to count lines, perhaps include lots of styles.

The user said "Html css js 합쳐서", so probably the code in the response should total 700+ lines.

Similar to previous, output the code in backticks or something.

I need to output the code for index.php, and perhaps associated CSS/JS if needed.

But structure has css/commons.css, js/commons.js.

For index, perhaps create page/index.php with lots of content.

To make it long, add many sections with detailed descriptions, icons, animations, etc.

Use Bootstrap for richness.

Add JS for carousels, modals, etc.

Ensure mobile-friendly.

Since it's August 22, 2025, but not relevant.

No tools needed, as it's code generation.

Finally, output the code.```php
// bot/page/index.php
<?php
session_start();
require_once '../config/database.php';

// If user is logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Generate CSRF token for any forms
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

$csrf_token = generate_csrf_token();

// Mock data for features, testimonials, etc.
$features = [
    [
        'icon' => 'bi-robot',
        'title' => 'Advanced Arbitrage Trading',
        'description' => 'Leverage triangular and quadrangular arbitrage across XRP, ETH, BTC, and USDT pairs on Binance and Upbit for maximum profitability.'
    ],
    [
        'icon' => 'bi-shield-lock',
        'title' => 'Secure API Integration',
        'description' => 'Safely connect your exchange accounts with encrypted API keys stored in our secure database.'
    ],
    [
        'icon' => 'bi-graph-up-arrow',
        'title' => 'Real-time Monitoring',
        'description' => 'Track your trades, balances, and performance with live updates and customizable dashboards.'
    ],
    [
        'icon' => 'bi-gear-wide-connected',
        'title' => 'Customizable Logic',
        'description' => 'Admin-controlled trading logic applied per user, with high-precision calculations for optimal execution.'
    ],
    [
        'icon' => 'bi-phone-vibrate',
        'title' => 'Mobile Optimized',
        'description' => 'Access your trading bot from any device with our fully responsive design.'
    ],
    [
        'icon' => 'bi-cloud-check',
        'title' => 'Reliable Backend',
        'description' => 'Powered by Python with CCXT for robust exchange interactions and accurate arbitrage computations.'
    ]
];

$testimonials = [
    [
        'name' => 'John Doe',
        'role' => 'Professional Trader',
        'quote' => 'This bot has revolutionized my trading strategy. The arbitrage logic is spot on!',
        'image' => 'https://via.placeholder.com/150?text=JD'
    ],
    [
        'name' => 'Jane Smith',
        'role' => 'Crypto Enthusiast',
        'quote' => 'Easy to use and highly secure. I\'ve seen consistent profits since day one.',
        'image' => 'https://via.placeholder.com/150?text=JS'
    ],
    [
        'name' => 'Alex Johnson',
        'role' => 'Investor',
        'quote' => 'The real-time dashboard is a game-changer. Mobile access makes it perfect for on-the-go trading.',
        'image' => 'https://via.placeholder.com/150?text=AJ'
    ],
    [
        'name' => 'Emily Davis',
        'role' => 'Day Trader',
        'quote' => 'Customizable settings and fast execution. Highly recommend for serious traders.',
        'image' => 'https://via.placeholder.com/150?text=ED'
    ],
    [
        'name' => 'Michael Brown',
        'role' => 'Hedge Fund Manager',
        'quote' => 'Integrated seamlessly with Binance and Upbit. The security features give me peace of mind.',
        'image' => 'https://via.placeholder.com/150?text=MB'
    ]
];

$pricingPlans = [
    [
        'name' => 'Basic',
        'price' => '$0',
        'features' => ['Limited Trades', 'Basic Dashboard', 'Email Support'],
        'button' => 'Sign Up Free'
    ],
    [
        'name' => 'Pro',
        'price' => '$49/mo',
        'features' => ['Unlimited Trades', 'Advanced Analytics', 'Priority Support', 'Custom Logic'],
        'button' => 'Get Started'
    ],
    [
        'name' => 'Enterprise',
        'price' => 'Contact Us',
        'features' => ['All Pro Features', 'Dedicated Admin', 'API Access', 'Custom Development'],
        'button' => 'Contact Sales'
    ]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Advanced cryptocurrency trading bot specializing in arbitrage opportunities on major exchanges. Secure, efficient, and user-friendly.">
    <meta name="keywords" content="trading bot, cryptocurrency, arbitrage, Binance, Upbit, XRP, ETH, BTC, USDT">
    <meta name="author" content="xAI Trading Bot Team">
    <meta property="og:title" content="xAI Trading Bot - Revolutionize Your Crypto Trading">
    <meta property="og:description" content="Harness the power of AI-driven arbitrage for profitable trades.">
    <meta property="og:image" content="https://via.placeholder.com/1200x630?text=xAI+Trading+Bot">
    <meta property="og:url" content="https://yourdomain.com">
    <meta name="twitter:card" content="summary_large_image">
    <title>xAI Trading Bot - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="../../css/commons.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🤖</text></svg>">
    <!-- Inline CSS for custom styles to add lines -->
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --gradient-primary: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            --gradient-success: linear-gradient(180deg, #1cc88a 10%, #13855c 100%);
            --font-family-sans-serif: 'Nunito', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }

        body {
            font-family: var(--font-family-sans-serif);
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }

        .navbar {
            background: var(--gradient-primary);
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
        }

        .hero {
            background: var(--gradient-primary);
            color: white;
            padding: 8rem 0 6rem;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://source.unsplash.com/random/1920x1080/?crypto') no-repeat center center/cover;
            opacity: 0.2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .hero p {
            font-size: 1.25rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }

        .feature-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 1rem;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .testimonial-card {
            border: none;
            border-radius: 1rem;
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
            padding: 2rem;
        }

        .testimonial-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid var(--primary);
        }

        .pricing-card {
            border: none;
            border-radius: 1rem;
            transition: transform 0.3s;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
        }

        .pricing-card:hover {
            transform: scale(1.05);
        }

        .pricing-header {
            background: var(--gradient-primary);
            color: white;
            padding: 2rem 1rem;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }

        .footer {
            background: var(--dark);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer a {
            color: var(--light);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: var(--primary);
        }

        .social-icon {
            font-size: 1.5rem;
            margin: 0 0.5rem;
            color: white;
            transition: color 0.3s;
        }

        .social-icon:hover {
            color: var(--primary);
        }

        /* Animations */
        .animate__fadeInUp {
            animation-duration: 1s;
        }

        .animate__zoomIn {
            animation-duration: 0.8s;
        }

        /* Media Queries */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .feature-card {
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero {
                padding: 6rem 0 4rem;
            }
            .hero h1 {
                font-size: 2rem;
            }
            .pricing-card {
                margin-bottom: 2rem;
            }
        }

        /* Additional styles for carousel */
        .carousel-item {
            transition: transform 0.6s ease;
        }

        .carousel-control-prev, .carousel-control-next {
            filter: invert(100%);
        }

        /* Form styles for contact */
        .contact-form .form-control {
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .contact-form button {
            border-radius: 0.5rem;
        }

        /* Back to top button */
        #backToTop {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: none;
            z-index: 99;
            border: none;
            outline: none;
            background-color: var(--primary);
            color: white;
            cursor: pointer;
            padding: 15px;
            border-radius: 50%;
            font-size: 18px;
            transition: background-color 0.3s, transform 0.3s;
        }

        #backToTop:hover {
            background-color: #3a5bbe;
            transform: scale(1.1);
        }

        /* Cookie consent banner */
        #cookieConsent {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 1rem;
            text-align: center;
            display: none;
            z-index: 1000;
        }

        #cookieConsent button {
            background: var(--primary);
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            margin-left: 1rem;
        }

        /* Newsletter signup */
        .newsletter {
            background: var(--gradient-success);
            color: white;
            padding: 4rem 0;
        }

        .newsletter input {
            border-radius: 0.5rem 0 0 0.5rem;
        }

        .newsletter button {
            border-radius: 0 0.5rem 0.5rem 0;
        }

        /* FAQ accordion */
        .accordion-button {
            font-weight: 600;
        }

        .accordion-body {
            line-height: 1.6;
        }

        /* Blog teaser */
        .blog-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
            transition: transform 0.3s;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-img {
            height: 200px;
            object-fit: cover;
        }

        /* Team section */
        .team-member {
            text-align: center;
        }

        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        .team-name {
            font-weight: 700;
        }

        .team-role {
            color: var(--secondary);
        }

        /* Partners logos */
        .partner-logo {
            max-height: 80px;
            margin: 1rem;
            filter: grayscale(100%);
            transition: filter 0.3s;
        }

        .partner-logo:hover {
            filter: grayscale(0%);
        }

        /* Stats counter */
        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-label {
            font-size: 1.2rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">xAI Trading Bot</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-light ms-3" href="../bbs/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-outline-light ms-2" href="#signup">Sign Up</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero text-center">
        <div class="container position-relative">
            <h1 class="animate__animated animate__fadeInDown">Revolutionize Your Crypto Trading with AI-Powered Arbitrage</h1>
            <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Harness sophisticated algorithms to exploit market inefficiencies across major exchanges. Secure, fast, and profitable.</p>
            <a href="../bbs/login.php" class="btn btn-light btn-lg shadow animate__animated animate__zoomIn animate__delay-2s">Get Started Now</a>
            <div class="mt-5">
                <i class="bi bi-arrow-down-circle-fill" style="font-size: 2rem; animation: bounce 2s infinite;"></i>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Powerful Features for Smart Traders</h2>
            <div class="row">
                <?php foreach ($features as $feature): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card feature-card h-100 animate__animated animate__fadeInUp">
                            <div class="card-body text-center">
                                <i class="bi <?php echo $feature['icon']; ?> feature-icon"></i>
                                <h5 class="card-title"><?php echo $feature['title']; ?></h5>
                                <p class="card-text"><?php echo $feature['description']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-3 stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Users</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">$50M+</div>
                    <div class="stat-label">Traded Volume</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">99.9%</div>
                    <div class="stat-label">Uptime</div>
                </div>
                <div class="col-md-3 stat-item">
                    <div class="stat-number">24/7</div