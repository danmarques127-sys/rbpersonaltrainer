<?php
declare(strict_types=1);

require_once __DIR__ . '/core/bootstrap.php';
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
  <link rel="stylesheet" href="/assets/css/home.css" />
  <link rel="stylesheet" href="/assets/css/global.css" />
</head>
<body>

<header id="hero-header">
  <!-- BACKGROUND VIDEO -->
  <video class="hero-video" id="bg-video" autoplay muted playsinline>
    <source id="bg-source" src="/assets/images/1.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <div class="hero-overlay">
    <div class="hero-topbar">
      <a href="/" class="hero-logo">
        <img src="/assets/images/logo.svg" alt="RB Personal Trainer Logo">
      </a>

      <nav id="nav-menu" class="hero-nav">
        <ul>
          <li><a href="/">Home</a></li>
          <li><a href="/about.html">About</a></li>
          <li><a href="/services.html">Services</a></li>
          <li><a href="/blog.html">Blog</a></li>
          <li><a href="/testimonials.html">Testimonials</a></li>
          <li><a href="/contact.html">Contact</a></li>

          <li class="mobile-only">
            <a href="/login.php" class="rb-mobile-login">Login</a>
          </li>
        </ul>
      </nav>

      <a href="/login.php" class="hero-login">Login</a>

      <button id="mobile-toggle" aria-label="Toggle navigation">☰</button>
    </div>

    <div class="hero-content">
      <p class="hero-eyebrow">Online Personal Training</p>

      <h1 class="hero-title" id="hero-title">
        Transform Your Body,<br>
        Transform Your Life.
      </h1>

      <p class="hero-subtitle" id="hero-subtitle">
        Premium online coaching with RB Personal Trainer, based in the Boston area and training clients all across the United States.
      </p>

      <p class="hero-quote" id="hero-quote">
        Strength starts in your mind before it appears in your body.
      </p>

      <div class="hero-ctas">
        <a href="/contact.html" class="hero-cta hero-cta-desktop">
          CONTACT US
          <span class="hero-cta-circle"><span class="hero-cta-arrow">➜</span></span>
        </a>

        <a href="sms:+18578913746" class="hero-cta hero-cta-mobile">
          TEXT US
          <span class="hero-cta-circle"><span class="hero-cta-arrow">➜</span></span>
        </a>
      </div>
    </div>

    <div class="hero-indicators">
      <button class="hero-dot hero-dot-active" data-index="0" aria-label="Video 1"></button>
      <button class="hero-dot" data-index="1" aria-label="Video 2"></button>
      <button class="hero-dot" data-index="2" aria-label="Video 3"></button>
      <button class="hero-dot" data-index="3" aria-label="Video 4"></button>
      <button class="hero-dot" data-index="4" aria-label="Video 5"></button>
    </div>
  </div>
</header>

<div id="intro">
  <div class="runner-container">
    <img src="/assets/images/corredor.svg" alt="RB runner logo">
  </div>
</div>

<div class="section-divider" role="separator" aria-hidden="true"></div>

<main>
  <section id="testimonial-highlight" class="section-testimonial">
    <div class="testimonial-inner">
      <div class="testimonial-video">
        <div class="video-frame">
          <video
            class="testimonial-video-player"
            src="/assets/images/textimonial.mp4"
            poster="/assets/images/textimonialfoto.png"
            controls
            playsinline
          ></video>

          <button class="video-play-overlay" aria-label="Play client testimonial">
            <span class="video-play-circle"><span class="video-play-icon">▶</span></span>
          </button>
        </div>

        <p class="video-caption">
          Real online coaching results with RB Personal Trainer – filmed with an actual client.
        </p>
      </div>

      <div class="testimonial-copy">
        <p class="section-eyebrow">Client Story · Online Personal Training</p>

        <h2 class="testimonial-heading">
          “I went from constant back pain to feeling strong, lean and confident again.”
        </h2>

        <p class="testimonial-text">
          Before starting with <strong>RB Personal Trainer</strong>, Zoe felt that her routine as a
          <strong>nurse</strong> was taking a toll on her body. Long shifts on her feet,
          physical demands and little time for herself left her feeling constantly tired,
          with limited mobility and low energy for everyday activities.
        </p>

        <p class="testimonial-text">
          From the beginning, Zoe’s goal was not just aesthetics, but to <strong>be more
          active</strong>, improve her <strong>mobility</strong> and move through daily life
          with confidence and less fatigue. With a fully customized <strong>online coaching
          program</strong>, weekly check-ins and practical guidance, she began training with
          structure that fit her real schedule, focusing on movements that translate
          directly to real life.
        </p>

        <p class="testimonial-text">
          Over the months, her progress became clear: Zoe <strong>progressed her loads</strong>,
          developed strength and control in <strong>more complex movement patterns</strong>,
          and now feels strong, capable and in control of her body. The result has been more
          energy at work, greater confidence in movement and a much healthier relationship
          with training. <strong>Watch the video</strong> to hear her story in her own words.
        </p>

        <p class="testimonial-meta">
          ZOE L. · ONLINE CLIENT · 23 · NURSE PROFESSIONAL · BOSTON → 100% ONLINE COACHING
        </p>

        <div class="testimonial-cta-row">
          <a href="/contact.html" class="testimonial-cta-link">
            Start your own transformation →
          </a>
        </div>
      </div>
    </div>
  </section>

  <section id="about-short" class="section-about-short">
    <div class="about-short-inner">
      <div class="about-photo-wrap">
        <div class="about-photo-frame">
          <img
            src="/assets/images/rafa-about.png"
            alt="RB Personal Trainer, online personal trainer specializing in online coaching for busy professionals."
            class="about-photo"
          >
        </div>
      </div>

      <div class="about-text-wrap">
        <div class="about-text-frame">
          <p class="section-eyebrow">About RB Personal Trainer · Online Personal Trainer</p>

          <h2 class="about-heading">
            High-touch online coaching for real people with real lives.
          </h2>

          <p class="about-text">
            <strong>RB Personal Trainer</strong> is a group of <strong>certified personal trainers</strong> who work one-on-one
            with clients across the entire country. The focus is simple: smart training,
            realistic nutrition, and clear structure that fits into a busy professional life.
          </p>

          <p class="about-text">
            Every program is customized – from <strong>fat loss and muscle gain</strong>
            to injury-friendly training, pre and postnatal coaching, and performance
            goals. No templates, no guesswork, just a clear plan and weekly
            accountability.
          </p>

          <p class="about-text">
            If you want coaches who understand deadlines, long workdays, and real life
            outside of the gym, <strong>RB Personal Trainer</strong> builds a process that you can actually follow –
            and sustain.
          </p>

          <a href="/about.html" class="about-short-link">
            Read our full story →
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="why-train">
    <div class="container">
      <p class="section-eyebrow">Why Train With</p>
      <h2 class="section-title">RB Personal Trainer</h2>

      <div class="why-grid">
        <div class="why-card">
          <h3>Customized Coaching</h3>
          <p>Every workout is fully adapted to your goals, lifestyle, and available
            equipment — so you can train at home, in the gym, or on the go with maximum efficiency, guided by RB Personal Trainer.
          </p>
        </div>

        <div class="why-card">
          <h3>Certified Personal Trainers</h3>
          <p>Professional guidance combined with science-based methods to guarantee
            progress without wasting time or risking injury.
          </p>
        </div>

        <div class="why-card">
          <h3>Proven Results</h3>
          <p>Track your evolution with weekly check-ins, strategy adjustments, and visible
            results in fat loss, muscle gain, performance and mindset.
          </p>
        </div>

        <div class="why-card">
          <h3>Support & Accountability</h3>
          <p>You’re not alone. You have guidance, motivation and coaching every step
            of the way to make sure you stay consistent and win.
          </p>
        </div>
      </div>

      <div class="why-dots">
        <button class="why-dot is-active" aria-label="Benefit 1"></button>
        <button class="why-dot" aria-label="Benefit 2"></button>
        <button class="why-dot" aria-label="Benefit 3"></button>
        <button class="why-dot" aria-label="Benefit 4"></button>
      </div>
    </div>

    <div class="divider-line"></div>
  </section>

  <section class="services-preview">
    <div class="container">
      <p class="section-eyebrow">Services Preview</p>
      <h2 class="section-title">Online Coaching Programs</h2>

      <div class="services-grid">
        <a href="/services.html#hypertrophy" class="service-tile service-tile--large">
          <div class="service-tile-media">
            <img src="/assets/images/service-hypertrophy.jpg" alt="Muscle gain coaching">
          </div>
          <div class="service-tile-overlay"></div>
          <div class="service-tile-content">
            <span class="service-tag">Hypertrophy</span>
            <h3>Muscle Gain</h3>
            <p>
              Structured strength training to build size, strength and aesthetics with
              progressive overload and precise planning.
            </p>
          </div>
        </a>

        <a href="/services.html#fat-loss" class="service-tile">
          <div class="service-tile-media">
            <img src="/assets/images/service-fatloss.jpg" alt="Fat loss coaching">
          </div>
          <div class="service-tile-overlay"></div>
          <div class="service-tile-content">
            <span class="service-tag">Fat Loss</span>
            <h3>Body Recomposition</h3>
            <p>
              Sustainable fat loss with smart training, habit coaching and realistic
              nutrition strategies.
            </p>
          </div>
        </a>

        <a href="/services.html#injury" class="service-tile">
          <div class="service-tile-media">
            <img src="/assets/images/service-injury.png" alt="Injury-safe training">
          </div>
          <div class="service-tile-overlay"></div>
          <div class="service-tile-content">
            <span class="service-tag">Injury Safe</span>
            <h3>Recovery &amp; Rebuild</h3>
            <p>
              Training adapted around injuries and limitations so you can progress
              safely without stopping.
            </p>
          </div>
        </a>

        <a href="/services.html#pre-post-natal" class="service-tile">
          <div class="service-tile-media">
            <img src="/assets/images/service-prenatal.jpg" alt="Pre and post natal training">
          </div>
          <div class="service-tile-overlay"></div>
          <div class="service-tile-content">
            <span class="service-tag">Pre &amp; Post Natal</span>
            <h3>Strong Pregnancy</h3>
            <p>
              Safe strength and mobility training tailored for every phase before
              and after pregnancy.
            </p>
          </div>
        </a>

        <a href="/services.html#running" class="service-tile">
          <div class="service-tile-media">
            <img src="/assets/images/service-running.jpg" alt="Running performance coaching">
          </div>
          <div class="service-tile-overlay"></div>
          <div class="service-tile-content">
            <span class="service-tag">Running Prep</span>
            <h3>Race &amp; Performance</h3>
            <p>
              Strength, conditioning and race-specific prep so you can run faster,
              safer and with more confidence.
            </p>
          </div>
        </a>
      </div>

      <div class="services-cta">
        <a href="/services.html" class="btn-outline">
          See All Services
        </a>
      </div>
    </div>

    <div class="divider-line"></div>
  </section>

  <section class="blog-preview" id="blog-preview">
    <div class="container">
      <p class="section-eyebrow">Blog Preview</p>
      <h2 class="section-title">Featured Training Tip</h2>

      <article class="blog-feature-card">
        <a href="blog.html" class="blog-feature-media">
          <img
            src="/assets/images/blog-feature.jpg"
            alt="How to stay consistent with your training"
          >
        </a>

        <div class="blog-feature-content">
          <span class="blog-feature-tag">Training Tip</span>

          <h3 class="blog-feature-title">
            <a href="/blog/example-article">
              How to stay consistent when life gets busy
            </a>
          </h3>

          <p class="blog-feature-excerpt">
            Learn how to build a realistic training routine that survives long workdays,
            travel, and family life — without losing your progress or motivation.
          </p>

          <div class="blog-feature-meta">
            <span class="blog-feature-date">Nov 30, 2025</span>
            <a href="/blog/example-article" class="blog-feature-read">
              Read article →
            </a>
          </div>
        </div>
      </article>

      <div class="blog-preview-cta">
        <a href="blog.html" class="btn-outline">
          See all tips on the Blog
        </a>
      </div>
    </div>
    <div class="divider-line"></div>
  </section>

  <section class="faq-section" id="faq">
    <div class="container">
      <p class="section-eyebrow">FAQ</p>
      <h2 class="section-title">Frequently Asked Questions</h2>

      <div class="faq-list">
        <div class="faq-item">
          <button class="faq-question">How does online coaching work?</button>
          <div class="faq-answer">
            All training is done remotely through personalized strategies, weekly check-ins
            and clear workout videos. Everything is tailored to your goals, lifestyle and
            available equipment — at home, at the gym or while traveling.
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">How often will I train per week?</button>
          <div class="faq-answer">
            It depends on your goal and schedule. Most clients train between 3 and 5 sessions
            per week. Each plan is fully adapted to your routine — no generic templates.
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">How does the payment work?</button>
          <div class="faq-answer">
            Payments are processed via monthly subscription using credit or debit card.
            It’s secure, automatic and hassle-free — no hidden fees or long-term contracts.
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">Can I cancel or pause my subscription?</button>
          <div class="faq-answer">
            Yes. You can cancel at any time. If you need to travel or take a break, you can
            request a pause instead of canceling, so your progress and coaching continuity
            are not lost.
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="footer-cta">
    <div class="footer-cta-inner">
      <p class="footer-cta-eyebrow">Online Personal Training</p>
      <h2 class="footer-cta-title">
        Ready to go full throttle in your transformation?
      </h2>
      <a href="/contact.html" class="footer-cta-button">Contact Us</a>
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
          Prefer a direct line to your coach? Reach out and let’s design your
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

<!-- JS -->
<script src="/assets/js/script.js"></script>

</body>
</html>
