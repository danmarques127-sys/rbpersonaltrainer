<?php
declare(strict_types=1);

/**
 * LOGIN RB PERSONAL TRAINER
 * public_html/login.php
 */

require_once __DIR__ . '/core/bootstrap.php';

// sessão já iniciada no bootstrap (se não estiver, bootstrap deve iniciar)
$pdo = getPDO();

$login  = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login    = trim((string)($_POST['login'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
        $errors[] = 'Please enter your email or username and password.';
    } else {

        // ✅ PLACEHOLDERS DIFERENTES (evita HY093)
        $sql = "
            SELECT 
                id,
                name,
                username,
                email,
                password_hash,
                role,
                status
            FROM users
            WHERE email = :email OR username = :username
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'email'    => $login,
            'username' => $login
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $errors[] = 'Invalid credentials.';
        } elseif (($user['status'] ?? '') !== 'active') {
            $errors[] = 'This account is inactive. Please contact support.';
        } elseif (!password_verify($password, (string)($user['password_hash'] ?? ''))) {
            $errors[] = 'Invalid credentials.';
        } else {

            session_regenerate_id(true);

            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = (string)($user['name'] ?? '');
            $_SESSION['role']      = (string)($user['role'] ?? 'user');

            // ✅ Redirects para a nova estrutura
            switch ($_SESSION['role']) {
                case 'admin':
                    header('Location: /dashboards/dashboard_admin.php');
                    break;

                case 'pro':
                case 'trainer':
                    header('Location: /dashboards/dashboard_pro.php');
                    break;

                default:
                    header('Location: /dashboards/dashboard_client.php');
                    break;
            }
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Online Personal Trainer | RB Personal Trainer | RB Coaching</title>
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
      ☰
    </button>
  </div>
</header>

<main class="login-main">
  <section class="login-section">
    <div class="login-container">
      <div class="login-logo">
        <img src="/assets/images/logo.svg" alt="RB Coaching Logo">
      </div>
      <p class="login-subtitle">
        Use your username or email to access your dashboard.
      </p>

      <?php if (!empty($errors)): ?>
        <div class="login-errors">
          <ul>
            <?php foreach ($errors as $err): ?>
              <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="post" action="/login.php" class="login-form" novalidate>

        <div class="form-group">
          <label for="login">Username or email</label>
          <input
            type="text"
            id="login"
            name="login"
            value="<?php echo htmlspecialchars($login, ENT_QUOTES, 'UTF-8'); ?>"
            placeholder="Enter your username"
            required
          >
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
          >
        </div>

        <button type="submit" class="login-button">
          Login
        </button>

        <p class="login-help">
          New client? Please contact RB Team to receive your access.
        </p>

        <div class="forgot-password-wrapper">
          <a href="/forgot_password.php" class="forgot-password-link">
            Forgot your password?
          </a>
        </div>
      </form>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="footer-cta">
    <div class="footer-cta-inner">
      <p class="footer-cta-eyebrow">Online Personal Training</p>
      <h2 class="footer-cta-title">
        Ready to start your transformation journey?
      </h2>
      <a href="/contact.html" class="footer-cta-button">
        Contact Us
      </a>
    </div>
  </div>

  <div class="footer-main">
    <div class="footer-col footer-brand">
      <a href="/" class="footer-logo">
        <img src="/assets/images/logo.svg" alt="RB Personal Trainer Logo">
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
          Prefer a direct line to your coach? Reach out and let's design your
          training strategy together.
        </p>

        <ul class="footer-contact-list">
          <li>
            <span class="footer-contact-label">Email:</span>
            <a href="mailto:rbpersonaltrainer@gmail.com" class="footer-email-link">
              rbpersonaltrainer@gmail.com
            </a>
          </li>
          <li>
            <span class="footer-contact-label">Location:</span>
            Boston, MA · Online clients across the US
          </li>
          <li class="footer-social-row">
            <span class="footer-contact-label">Social:</span>
            <div class="footer-social-icons">
              <a class="social-icon" href="https://www.instagram.com/rbpersonaltrainer" target="_blank" rel="noopener">
                <img src="/assets/images/instagram.png" alt="Instagram Logo">
              </a>
              <a class="social-icon" href="https://www.facebook.com/rbpersonaltrainer" target="_blank" rel="noopener">
                <img src="/assets/images/facebook.png" alt="Facebook Logo">
              </a>
              <a class="social-icon" href="https://www.linkedin.com" target="_blank" rel="noopener">
                <img src="/assets/images/linkedin.png" alt="LinkedIn Logo">
              </a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <p class="footer-bottom-text">
      © 2025 RB Personal Trainer. All rights reserved.
    </p>
  </div>

  <span id="siteseal">
    <script async type="text/javascript"
      src="https://seal.godaddy.com/getSealBasic?sealID=ZkPWwjuRTRjVQFUFgc0Rbq0tXvQPJH1VMc1qZxPprN1MXevnuGgMbIBtJIAE">
    </script>
  </span>
</footer>

<!-- JS EXTERNO GERAL DO SITE -->
<script src="/assets/js/script.js"></script>

<!-- JS só para o menu mobile desse header novo -->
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
