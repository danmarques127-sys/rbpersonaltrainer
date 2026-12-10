<?php
declare(strict_types=1);

require_once __DIR__ . '/core/bootstrap.php';

$pdo       = getPDO();
$errors    = [];
$success   = '';
$mailError = '';

// Helper: pegar env de forma segura
$env = function (string $key, string $default = ''): string {
    $v = getenv($key);
    if ($v !== false && $v !== '') return (string)$v;
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') return (string)$_ENV[$key];
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') return (string)$_SERVER[$key];
    return $default;
};

// Ambiente
$appEnv  = strtolower($env('APP_ENV', 'production'));
$isLocal = ($appEnv === 'local');

// âœ… Brevo API Key (do .env)
$brevoApiKey = $env('BREVO_API_KEY', '');

// âœ… FROM (sender verificado no Brevo)
$fromEmail = $env('MAIL_FROM_EMAIL', 'contactus@rbpersonaltrainer.com');
$fromName  = $env('MAIL_FROM_NAME', 'RB Personal Trainer');

// Base URL dinÃ¢mica + subpasta opcional (APP_BASE_PATH="/rbpersonaltrainer")
$buildBaseUrl = function () use ($env): string {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    $scheme = $isHttps ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $base = $scheme . '://' . $host;

    $basePath = trim($env('APP_BASE_PATH', ''));
    if ($basePath !== '') {
        if ($basePath[0] !== '/') $basePath = '/' . $basePath;
        $base = rtrim($base, '/') . $basePath;
    }

    return rtrim($base, '/');
};

/**
 * Envia email via Brevo Transactional API (porta 443)
 */
$sendBrevoTransactional = function (
    string $apiKey,
    string $fromEmail,
    string $fromName,
    string $toEmail,
    string $toName,
    string $subject,
    string $textContent,
    string $htmlContent = ''
): array {
    if ($apiKey === '') {
        return ['ok' => false, 'error' => 'Missing BREVO_API_KEY in .env'];
    }

    if (!function_exists('curl_init')) {
        return ['ok' => false, 'error' => 'cURL is not enabled on this server'];
    }

    $endpoint = 'https://api.brevo.com/v3/smtp/email';

    $payload = [
        'sender' => [
            'name'  => $fromName,
            'email' => $fromEmail,
        ],
        'to' => [
            [
                'email' => $toEmail,
                'name'  => $toName,
            ]
        ],
        'subject'     => $subject,
        'textContent' => $textContent,
    ];

    if (trim($htmlContent) !== '') {
        $payload['htmlContent'] = $htmlContent;
    }

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'accept: application/json',
            'content-type: application/json',
            'api-key: ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => 15,
    ]);

    $respBody = (string)curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($respBody === '' && $curlErr !== '') {
        return ['ok' => false, 'error' => 'cURL error: ' . $curlErr];
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        return ['ok' => false, 'error' => 'Brevo HTTP ' . $httpCode . ' response: ' . $respBody];
    }

    return ['ok' => true, 'response' => $respBody];
};

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));

    if ($email === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $token = bin2hex(random_bytes(32));

            $del = $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?');
            $del->execute([(int)$user['id']]);

            $ins = $pdo->prepare("
                INSERT INTO password_resets (user_id, token, expires_at)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))
            ");
            $ins->execute([(int)$user['id'], $token]);

            $baseUrl   = $buildBaseUrl();
            $resetLink = $baseUrl . '/client_change_password.php?token=' . urlencode($token);

            $subject  = 'RB Personal Trainer - Reset your password';
            $userName = (string)($user['name'] ?? 'there');

            $messageText =
                "Hi {$userName},\n\n"
                . "We received a request to reset your password.\n"
                . "Click the link below to create a new password:\n\n"
                . "{$resetLink}\n\n"
                . "If you did not request this, you can ignore this email.\n\n"
                . "RB Personal Trainer";

            $messageHtml =
                '<div style="font-family:Arial,sans-serif;line-height:1.6;">'
                . '<p>Hi ' . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>We received a request to reset your password.</p>'
                . '<p><a href="' . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . '" '
                . 'style="display:inline-block;padding:12px 18px;background:#f9a826;color:#000;text-decoration:none;border-radius:8px;font-weight:600;">'
                . 'Reset password</a></p>'
                . '<p style="margin-top:14px;font-size:12px;color:#666;">If you did not request this, you can ignore this email.</p>'
                . '<p style="margin-top:14px;font-size:12px;color:#666;">RB Personal Trainer</p>'
                . '</div>';

            $send = $sendBrevoTransactional(
                $brevoApiKey,
                $fromEmail,
                $fromName,
                (string)$user['email'],
                (string)($user['name'] ?? ''),
                $subject,
                $messageText,
                $messageHtml
            );

            if (!$send['ok']) {
                error_log('[RESET BREVO API] ' . ($send['error'] ?? 'Unknown error'));
                $mailError = $isLocal
                    ? ('Error sending email: ' . ($send['error'] ?? 'Unknown error'))
                    : 'Error sending email. Please try again later.';
            }
        }

        $success = 'If this email is registered, a reset link has been sent.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Forgot Password | RB Personal Trainer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- SEO BASICS -->
  <meta name="description" content="Online personal training and coaching with RB Personal Trainer, a Boston-based personal trainer helping clients all over the United States transform their body, health and lifestyle with customized workout and nutrition guidance." />
  <meta name="author" content="RB Personal Trainer" />
  <meta name="theme-color" content="#FF7A00" />

  <!-- CANONICAL -->
  <link rel="canonical" href="https://www.rbpersonaltrainer.com/" />

  <!-- FAVICONS -->
  <link rel="icon" href="/assets/images/favicon.ico" type="image/x-icon">
  <link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon-16.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon.png">

  <link rel="manifest" href="/assets/images/site.webmanifest">
  <meta name="msapplication-TileColor" content="#FF7A00">
  <meta name="msapplication-TileImage" content="/assets/images/mstile-150x150.png">

    <style>
    .login-back-link{color:#f9a826;text-decoration:none;font-weight:500;position:relative;padding-bottom:3px}
    .login-back-link::after{content:'';position:absolute;left:0;bottom:0;width:100%;height:2px;background:#f9a826}
    .login-back-link:hover{opacity:.85}
    .login-errors{margin-top:12px}
  </style>

  <!-- OPEN GRAPH / FACEBOOK -->
  <meta property="og:type" content="website" />
  <meta property="og:title" content="RB Personal Trainer | Online Coaching" />
  <meta property="og:description" content="Transform your body and your lifestyle with RB Personal Trainer. Online coaching, custom workout plans and ongoing support, based in the Boston area and serving clients across the United States." />
  <meta property="og:url" content="https://www.rbpersonaltrainer.com/" />
  <meta property="og:site_name" content="RB Personal Trainer" />
  <meta property="og:locale" content="en_US" />
  <meta property="og:image" content="https://www.rbpersonaltrainer.com/assets/images/og-rb-personal-trainer.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />

  <!-- TWITTER CARDS -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="RB Personal Trainer | Online Personal Training" />
  <meta name="twitter:description" content="Online coaching, customized training plans and ongoing support with RB Personal Trainer. Boston-based, serving high-end clients online across the United States." />
  <meta name="twitter:image" content="https://www.rbpersonaltrainer.com/assets/images/og-rb-personal-trainer.jpg" />
  <meta name="twitter:creator" content="@rbpersonaltrainer" />

  <!-- GEO / LOCAL -->
  <meta name="geo.region" content="US-MA" />
  <meta name="geo.placename" content="Boston" />

  <!-- JSON-LD: ORGANIZATION (RB PERSONAL TRAINER) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "@id": "https://www.rbpersonaltrainer.com/#organization",
    "name": "RB Personal Trainer",
    "alternateName": [],
    "url": "https://www.rbpersonaltrainer.com/",
    "logo": "https://www.rbpersonaltrainer.com/assets/images/logo.png",
    "image": "https://www.rbpersonaltrainer.com/assets/images/logo.png",
    "description": "Premium online personal training and coaching brand, helping clients across the United States with customized coaching for fat loss, muscle gain, recovery and performance.",
    "sameAs": [
      "https://www.instagram.com/rbpersonaltrainer",
      "https://www.facebook.com/rbpersonaltrainer"
    ],
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Boston",
      "addressRegion": "MA",
      "addressCountry": "US"
    },
    "areaServed": {
      "@type": "Country",
      "name": "United States"
    },
    "knowsAbout": [
      "online personal training",
      "hypertrophy training",
      "weight loss and fat loss",
      "functional training",
      "injury recovery exercises",
      "pre and postnatal training",
      "cardio and running preparation",
      "lifestyle and mindset coaching"
    ]
  }
  </script>

  <!-- JSON-LD: LOCAL BUSINESS (ONLINE COACHING BRAND + LOCAL SEO AREAS) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "@id": "https://www.rbpersonaltrainer.com/#localbusiness",
    "name": "RB Personal Trainer",
    "alternateName": "RB Personal Trainer",
    "url": "https://www.rbpersonaltrainer.com/",
    "image": "https://www.rbpersonaltrainer.com/assets/images/logo.png",
    "logo": "https://www.rbpersonaltrainer.com/assets/images/logo.png",
    "description": "Premium online personal training and coaching for professionals and high-income clients in the Boston area and across Massachusetts, with customized programs for fat loss, muscle gain and performance.",
    "priceRange": "$$$",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Boston",
      "addressRegion": "MA",
      "addressCountry": "US"
    },
    "areaServed": [
      { "@type": "City", "name": "Boston" },
      { "@type": "City", "name": "Cambridge" },
      { "@type": "City", "name": "Brookline" },
      { "@type": "City", "name": "Newton" },
      { "@type": "City", "name": "Wellesley" },
      { "@type": "City", "name": "Weston" },
      { "@type": "City", "name": "Dover" },
      { "@type": "City", "name": "Lexington" },
      { "@type": "City", "name": "Concord" },
      { "@type": "City", "name": "Needham" },
      { "@type": "City", "name": "Winchester" },
      { "@type": "City", "name": "Belmont" },
      { "@type": "City", "name": "Wayland" },
      { "@type": "City", "name": "Sudbury" },
      { "@type": "City", "name": "Lincoln" },
      { "@type": "City", "name": "Carlisle" },
      { "@type": "City", "name": "Sherborn" },
      { "@type": "City", "name": "Medfield" },
      { "@type": "City", "name": "Westwood" },
      { "@type": "City", "name": "Hingham" },
      { "@type": "City", "name": "Cohasset" },
      { "@type": "City", "name": "Duxbury" },
      { "@type": "City", "name": "Marblehead" },
      { "@type": "City", "name": "Manchester-by-the-Sea" },
      { "@type": "City", "name": "Andover" },
      { "@type": "City", "name": "North Andover" },
      { "@type": "City", "name": "Arlington" },
      { "@type": "City", "name": "Milton" },
      { "@type": "City", "name": "Somerville" },
      { "@type": "City", "name": "Beverly" },
      { "@type": "City", "name": "Winthrop" },
      { "@type": "City", "name": "Watertown" },
      { "@type": "City", "name": "Woburn" },
      { "@type": "City", "name": "Burlington" },
      { "@type": "City", "name": "Reading" },
      { "@type": "City", "name": "North Reading" },
      { "@type": "City", "name": "Stoneham" },
      { "@type": "City", "name": "Melrose" },
      { "@type": "City", "name": "Sharon" },
      { "@type": "City", "name": "Needham Heights" },
      { "@type": "City", "name": "Chestnut Hill" }
    ],
    "parentOrganization": {
      "@id": "https://www.rbpersonaltrainer.com/#organization"
    }
  }
  </script>

  <!-- CSS -->
  <link rel="stylesheet" href="/assets/css/login.css" />
  <link rel="stylesheet" href="/assets/css/global.css" />
  <link rel="stylesheet" href="/assets/css/header.css" />
  <link rel="stylesheet" href="/assets/css/footer.css" />
</head>
<body>

<header id="rb-static-header" class="rbf1-header">
  <div class="rbf1-topbar">
    <a href="/" class="rbf1-logo">
      <img src="/assets/images/logo.svg" alt="RB Personal Trainer Logo">
    </a>

    <nav class="rbf1-nav" id="rbf1-nav">
      <ul>
        <li><a href="/index.php" class="rbf1-link rbf1-link-active">Home</a></li>
        <li><a href="/about.html">About</a></li>
        <li><a href="/services.html">Services</a></li>
        <li><a href="/blog.html">Blog</a></li>
        <li><a href="/testimonials.html">Testimonials</a></li>
        <li><a href="/contact.html">Contact</a></li>

        <li class="mobile-only">
          <a href="/login.php" class="rb-mobile-logout">Login</a>
        </li>
      </ul>
    </nav>

    <div class="rbf1-right">
      <a href="/login.php" class="rbf1-login">Login</a>
    </div>

    <button id="rbf1-toggle" class="rbf1-mobile-toggle" aria-label="Toggle navigation">
      â˜°
    </button>
  </div>
</header>

<main class="login-main">
  <section class="login-section">
    <div class="login-container">
      <div class="login-logo">
        <img src="assets/images/logo.svg" alt="RB Coaching Logo">
      </div>

      <p class="login-subtitle">
        Enter the email address associated with your account and weâ€™ll send you a link to reset your password.
      </p>

      <?php if (!empty($errors)): ?>
        <div class="login-errors">
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars((string)$err, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="login-success">
          <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
        </div>
      <?php endif; ?>

      <?php if ($mailError !== ''): ?>
        <div class="login-errors">
          <ul>
            <li><?php echo htmlspecialchars($mailError, ENT_QUOTES, 'UTF-8'); ?></li>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="forgot_password.php" class="login-form" novalidate>
        <div class="form-group">
          <label for="email">Email address</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <button type="submit" class="login-button">Send reset link</button>

        <p class="login-help">
          Remember your password?
          <a href="login.php" class="login-back-link">Back to login</a>
        </p>
      </form>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="footer-cta">
    <div class="footer-cta-inner">
      <p class="footer-cta-eyebrow">Online Personal Training</p>
      <h2 class="footer-cta-title">Ready to go full throttle in your transformation?</h2>
      <a href="/contact.html" class="footer-cta-button">Contact Us</a>
    </div>
  </div>

  <div class="footer-main">
    <div class="footer-col footer-brand">
      <a href="/" class="footer-logo">
        <img src="assets/images/logo.svg" alt="RB Personal Trainer Logo">
      </a>
      <p class="footer-text">
        RB Personal Trainer offers complete online coaching with customized
        workout plans, fat-loss programs, muscle-building strategies and
        habit coaching. Train with a certified personal trainer and get
        real results at home, in the gym or wherever you are.
      </p>
    </div>

    <div class="footer-col footer-nav">
      <h3 class="footer-heading">Navigate</h3>
      <ul class="footer-links">
        <li><a href="/">Home</a></li>
        <li><a href="/about.html">About</a></li>
        <li><a href="/services.html">Services</a></li>
        <li><a href="/blog.html">Blog</a></li>
        <li><a href="/testimonials.html">Testimonials</a></li>
        <li><a href="/contact.html">Contact</a></li>
      </ul>
    </div>

    <div class="footer-col footer-legal">
      <h3 class="footer-heading">Legal</h3>
      <ul class="footer-legal-list">
        <li><a href="/privacy.html">Privacy Policy</a></li>
        <li><a href="/terms.html">Terms of Use</a></li>
        <li><a href="/cookies.html">Cookie Policy</a></li>
      </ul>
    </div>

    <div class="footer-col footer-contact">
      <h3 class="footer-heading">Contact</h3>

      <div class="footer-contact-block">
        <p class="footer-text footer-contact-text">
          Prefer a direct line to your coach? Reach out and letâ€™s design your training strategy together.
        </p>

        <ul class="footer-contact-list">
          <li>
            <span class="footer-contact-label">Email:</span>
            <a href="mailto:rbpersonaltrainer@gmail.com" class="footer-email-link">rbpersonaltrainer@gmail.com</a>
          </li>
          <li>
            <span class="footer-contact-label">Location:</span>
            Boston, MA Â· Online clients across the US
          </li>
          <li class="footer-social-row">
            <span class="footer-contact-label">Social:</span>
            <div class="footer-social-icons">
              <a class="social-icon" href="https://www.instagram.com/rbpersonaltrainer" target="_blank" rel="noopener">
                <img src="assets/images/instagram.png" alt="Instagram Logo">
              </a>
              <a class="social-icon" href="https://www.facebook.com/rbpersonaltrainer" target="_blank" rel="noopener">
                <img src="assets/images/facebook.png" alt="Facebook Logo">
              </a>
              <a class="social-icon" href="https://www.linkedin.com" target="_blank" rel="noopener">
                <img src="assets/images/linkedin.png" alt="LinkedIn Logo">
              </a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p class="footer-bottom-text">Â© 2025 RB Personal Trainer. All rights reserved.</p>
  </div>
</footer>

<script src="script.js"></script>
<script>
  (function () {
    const toggle = document.getElementById('rbf1-toggle');
    const nav = document.getElementById('rbf1-nav');
    if (toggle && nav) {
      toggle.addEventListener('click', function () {
        nav.classList.toggle('rbf1-open');
      });
    }
  })();
</script>

</body>
</html>

