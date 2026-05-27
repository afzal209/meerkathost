<?php
// PHP Mailer Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and capture inputs
    $name = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $country_code = htmlspecialchars(strip_tags(trim($_POST['country_code'])));
    $phone = htmlspecialchars(strip_tags(trim($_POST['phone'])));
    $department = htmlspecialchars(strip_tags(trim($_POST['department'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // Set up the email
    $to = "info@hostmeerkat.co.uk";
    $subject = "New Enquiry: " . $department . " - HostMeerkat";
    
    $email_body = "You have received a new message from your website contact form.\n\n";
    $email_body .= "Name: {$name}\n";
    $email_body .= "Email: {$email}\n";
    $email_body .= "Phone: {$country_code} {$phone}\n";
    $email_body .= "Department: {$department}\n\n";
    $email_body .= "Message:\n{$message}\n";

    // Headers
    $headers = "From: noreply@hostmeerkat.cloud\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Send email and redirect back with success/error flag
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if (mail($to, $subject, $email_body, $headers)) {
            header("Location: contact.php?sent=1");
            exit;
        } else {
            header("Location: contact.php?error=1");
            exit;
        }
    } else {
        header("Location: contact.php?error=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us – HostMeerkat</title>

  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_us">
  <meta name="description" content="Get in touch with HostMeerkat — sales, billing, and technical support. We're here 24/7.">
  <meta name="theme-color" content="#2b2f32">
  <meta property="og:site_name" content="HostMeerKat">
  <meta property="og:url" content="https://hostmeerkat.co.uk/contact.php">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="shortcut icon" href="assets/images/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <link rel="stylesheet" type="text/css" href="assets/css/main.css">
  <link rel="stylesheet" type="text/css" href="assets/css/style.css">
  <link rel="stylesheet" type="text/css" href="assets/css/customize.css">

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --primary:           #3B82F6;
      --primary-gradient:  linear-gradient(135deg, #3B82F6, #06B6D4);
      --accent-gradient:   linear-gradient(135deg, #2f86ff 0%, #7b61ff 55%, #00d4ff 100%);
      --dark-bg:           #0B1120;
      --dark-secondary:    #0F172A;
      --dark-card:         rgba(255,255,255,0.06);
      --border-color:      rgba(255,255,255,0.13);
      --text-light:        #F8FAFC;
      --text-muted:        #CBD5E1;
      --radius:            14px;
      --radius-accent:     28px 4px 28px 4px;
    }

    html { scroll-behavior: smooth; overflow-x: clip; }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--dark-bg);
      color: var(--text-light);
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
      position: relative;
      z-index: 1;
    }

    /* Hero */
    .contact-hero {
      position: relative;
      padding: clamp(64px, 10vw, 96px) 0 clamp(48px, 8vw, 72px);
      background:
        radial-gradient(ellipse 80% 60% at 50% -10%, rgba(47,134,255,0.18), transparent),
        radial-gradient(circle at 80% 70%, rgba(123,97,255,0.10), transparent 50%),
        var(--dark-secondary);
      z-index: 1;
    }

    .contact-hero::after {
      content: '';
      position: absolute;
      bottom: -1px; left: 0; right: 0;
      height: 60px;
      background: linear-gradient(to bottom, transparent, var(--dark-bg));
      pointer-events: none;
    }

    .badge-custom {
      background: rgba(59,130,246,0.15);
      color: var(--primary);
      padding: 0.375rem 0.875rem;
      border-radius: 50px;
      font-size: 0.82rem;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      letter-spacing: 0.04em;
      margin-bottom: 1rem;
    }

    .badge-dot {
      width: 7px; height: 7px;
      border-radius: 50%;
      background: var(--primary);
      animation: pulseDot 1.8s ease-in-out infinite;
    }

    @keyframes pulseDot {
      0%,100% { opacity:1; transform:scale(1); }
      50% { opacity:0.4; transform:scale(1.5); }
    }

    .hero-heading {
      font-size: clamp(2.2rem, 4.5vw, 3.4rem);
      font-weight: 800;
      line-height: 1.1;
      letter-spacing: -0.03em;
      margin-bottom: 1rem;
      text-align: center;
      color: #fff;
    }

    .hero-heading .heading-gradient {
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-intro {
      text-align: center;
      color: var(--text-muted);
      font-size: 1.05rem;
      line-height: 1.75;
      max-width: 640px;
      margin: 0 auto 2rem;
    }

    .hero-intro strong { color: #fff; }

    .btn-touch {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.7rem 1.4rem;
      border-radius: 10px;
      background: rgba(59,130,246,0.12);
      border: 1px solid rgba(59,130,246,0.35);
      color: #93c5fd;
      font-weight: 600;
      font-size: 0.9rem;
      text-decoration: none;
      transition: all 0.25s ease;
    }

    .btn-touch:hover {
      background: rgba(59,130,246,0.2);
      color: #fff;
      border-color: rgba(59,130,246,0.55);
    }

    /* Main contact section */
    .contact-main {
      padding: clamp(48px, 8vw, 80px) 0 clamp(64px, 10vw, 100px);
      position: relative;
      z-index: 1;
    }

    .contact-layout {
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 2rem;
      align-items: stretch; /* Forces equal height */
    }

    /* Info cards */
    .info-cards {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
      height: 100%; /* Stretches to fill the container */
    }

    .info-card {
      background: var(--dark-card);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-accent);
      padding: 1.75rem 1.5rem;
      text-align: center;
      position: relative;
      transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
      flex: 1; /* Makes all 3 cards stretch equally */
      display: flex;
      flex-direction: column;
      justify-content: center; /* Centers content vertically */
    }

    .info-card::before,
    .info-card::after {
      content: '';
      position: absolute;
      width: 18px;
      height: 18px;
      border: 2px solid rgba(59,130,246,0.5);
      pointer-events: none;
    }

    .info-card::before {
      top: 10px; right: 10px;
      border-left: none; border-bottom: none;
      border-radius: 0 4px 0 0;
    }

    .info-card::after {
      bottom: 10px; left: 10px;
      border-right: none; border-top: none;
      border-radius: 0 0 0 4px;
    }

    .info-card:hover {
      transform: translateY(-4px);
      border-color: rgba(59,130,246,0.35);
      box-shadow: 0 16px 40px rgba(0,0,0,0.25);
    }

    .info-card-icon {
      width: 52px;
      height: 52px;
      margin: 0 auto 1rem;
      border-radius: 12px;
      background: rgba(59,130,246,0.12);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      color: #67e8f9;
    }

    .info-card h3 {
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      color: #fff;
    }

    .info-card p,
    .info-card a {
      color: var(--text-muted);
      font-size: 0.95rem;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.2s;
      margin-bottom: 0;
    }

    .info-card a:hover { color: #93c5fd; }

    /* Form card */
    .form-card {
      background: var(--dark-card);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-accent);
      padding: clamp(1.5rem, 4vw, 2.25rem);
      position: relative;
    }

    .form-card::before,
    .form-card::after {
      content: '';
      position: absolute;
      width: 22px;
      height: 22px;
      border: 2px solid rgba(59,130,246,0.45);
      pointer-events: none;
    }

    .form-card::before {
      top: 12px; right: 12px;
      border-left: none; border-bottom: none;
    }

    .form-card::after {
      bottom: 12px; left: 12px;
      border-right: none; border-top: none;
    }

    .form-card h2 {
      font-size: 1.35rem;
      font-weight: 800;
      margin-bottom: 0.35rem;
      color: #fff;
    }

    .form-card .form-sub {
      color: var(--text-muted);
      font-size: 0.9rem;
      margin-bottom: 1.5rem;
    }

    .form-group { margin-bottom: 1.1rem; }

    .form-group label {
      display: block;
      font-size: 0.88rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
      color: #e2e8f0;
    }

    .form-group label .req { color: #f87171; }

    .form-control-custom,
    .form-select-custom {
      width: 100%;
      padding: 0.75rem 1rem;
      background: rgba(15,23,42,0.65);
      border: 1px solid rgba(255,255,255,0.14);
      border-radius: 10px;
      color: #f8fafc;
      font-size: 0.95rem;
      font-family: inherit;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control-custom::placeholder { color: #64748b; }

    .form-control-custom:focus,
    .form-select-custom:focus {
      outline: none;
      border-color: rgba(59,130,246,0.55);
      box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }

    .form-select-custom {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      padding-right: 2.5rem;
    }

    .form-select-custom option { background: #0f172a; color: #fff; }

    textarea.form-control-custom {
      min-height: 120px;
      resize: vertical;
    }

    .phone-row {
      display: grid;
      grid-template-columns: 110px 1fr;
      gap: 0.65rem;
    }

    .terms-row {
      display: flex;
      align-items: flex-start;
      gap: 0.65rem;
      margin: 1.25rem 0 1.5rem;
    }

    .terms-row input[type="checkbox"] {
      width: 18px;
      height: 18px;
      margin-top: 2px;
      accent-color: var(--primary);
      flex-shrink: 0;
    }

    .terms-row label {
      font-size: 0.85rem;
      font-weight: 400;
      color: var(--text-muted);
      line-height: 1.55;
      margin: 0;
    }

    .terms-row a {
      color: #60a5fa;
      text-decoration: underline;
    }

    .terms-row a:hover { color: #93c5fd; }

    .btn-submit {
      width: 100%;
      padding: 0.9rem 1.5rem;
      border: none;
      border-radius: 10px;
      background: var(--primary-gradient);
      color: #fff;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      transition: opacity 0.25s, transform 0.25s, box-shadow 0.25s;
      box-shadow: 0 10px 28px rgba(59,130,246,0.3);
    }

    .btn-submit:hover:not(:disabled) {
      opacity: 0.92;
      transform: translateY(-2px);
      box-shadow: 0 16px 36px rgba(59,130,246,0.38);
    }

    .btn-submit:disabled {
      opacity: 0.65;
      cursor: not-allowed;
    }

    .form-alert {
      border-radius: 10px;
      padding: 0.85rem 1rem;
      font-size: 0.9rem;
      margin-bottom: 1rem;
      display: none;
    }

    .form-alert.is-visible { display: block; }

    .form-alert-success {
      background: rgba(16,185,129,0.12);
      border: 1px solid rgba(16,185,129,0.25);
      color: #6ee7b7;
    }

    .form-alert-error {
      background: rgba(239,68,68,0.1);
      border: 1px solid rgba(239,68,68,0.22);
      color: #fca5a5;
    }

    .footer-section-bg { padding: 0; }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .fade-up { animation: fadeUp 0.65s ease forwards; }

    @media (max-width: 991px) {
      .contact-layout { grid-template-columns: 1fr; }
      .info-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
      }
    }

    @media (max-width: 767px) {
      .info-cards { grid-template-columns: 1fr; }
      .phone-row { grid-template-columns: 96px 1fr; }
    }
  </style>
</head>
<body>

  <div class="sale_banner">
    <div class="container-fluid container-custom">
      <div class="row d-flex justify-content-between">
        <div class="col-lg-4 d-flex align-items-center">
          <div class="d-flex align-items-center mr-auto sale_banner-left">
            <span class="sale-l">15% Discount off First month</span>
          </div>
        </div>
        <div class="col-lg-4 d-flex align-items-center">
          <div class="d-flex align-items-center mx-auto sale_banner-center">
            <div class="text-center"><h6 class="sale-i my-0 mx-2"><span id="sale-d" class="mr-1"></span>Days</h6></div>
            <div class="text-center"><h6 class="sale-i my-0 mx-2"><span id="sale-h" class="mr-1"></span>Hours</h6></div>
            <div class="text-center"><h6 class="sale-i my-0 mx-2"><span id="sale-m" class="mr-1"></span>Minutes</h6></div>
            <div class="text-center"><h6 class="sale-i my-0 mx-2"><span id="sale-s" class="mr-1"></span>Seconds</h6></div>
          </div>
        </div>
        <div class="col-lg-4 d-flex justify-content-between">
          <div class="d-flex align-items-center ms-auto sale_banner-right">
            <div class="sale-r" id="btnCode"><i class="fa-solid fa-paperclip"></i><span id="couponCode">Type15</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="object_1 text-center">
    <img src="assets/images/vector_object_1.png" class="img-fluid" alt="">
  </div>

  <nav id="fixedR" class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid container-custom">
        <a class="navbar-brand text-white" href="index.html">
            <div class="d-flex">
                <img class="mr-2" src="assets/images/logo.png">
                <h2 class="mb-0 d-flex align-items-center">Host<span>Meerkat</span></h2>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarType" aria-controls="navbarType" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-start-lg" tabindex="-1" id="navbarType" aria-labelledby="navbarType">
            <div class="offcanvas-header d-flex d-lg-none">
                <div class="d-flex">
                    <img class="mr-2" src="assets/images/logo.png">
                    <h2 class="mb-0 d-flex align-items-center">Host<span>Meerkat</span></h2>
                </div>
            </div>
            <div class="offcanvas-body p-lg-0">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="index.html#" data-bs-toggle="dropdown">Hosting</a>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item text-white" href="web-hosting.html">Web Hosting <span class="d-block">UK servers</span></a></li>
                          <li><a class="dropdown-item text-white" href="reseller-hosting.html">Reseller Hosting <span class="d-block">UK Resellers</span></a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact</a>
                    </li>
                    <div class="button">
                        <div class="dropdown">
                            <a href="index.html#" class="btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><img src="assets/images/user.svg"> Login</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="#">
                                <li><a class="dropdown-item text-white" href="https://hostmeerkat.co.uk/clients/login">Client Area <span class="d-block">Billing and Support</span></a></li>
                                <li><a class="dropdown-item text-white" href="index.html#">Web Panel <span class="d-block">cPanel Management</span></a></li>
                            </ul>
                        </div>
                    </div>
                </ul>
            </div>
        </div>
    </div>
  </nav>

  <section class="contact-hero">
    <div class="container text-center fade-up">
      <div class="badge-custom">
        <span class="badge-dot"></span> Get in Touch
      </div>
      <h1 class="hero-heading">Contact <span class="heading-gradient">Us</span></h1>
      <p class="hero-intro">
        Have a question about <strong>HostMeerkat</strong> hosting, billing, or migration?
        Our team is ready to help — reach out by form, email, or client area support.
      </p>
      <a href="https://clients.hostmeerkat.co.uk/login" class="btn-touch">
        <i class="fa-solid fa-headset"></i> Client Support Portal
      </a>
    </div>
  </section>

  <section class="contact-main">
    <div class="container">
      <div class="contact-layout fade-up">

        <div class="info-cards">
          <div class="info-card">
            <div class="info-card-icon"><i class="fa-solid fa-location-dot"></i></div>
            <h3>Our Location</h3>
            <p>United Kingdom<br>London-based UK servers</p>
          </div>
          <div class="info-card">
            <div class="info-card-icon"><i class="fa-solid fa-envelope"></i></div>
            <h3>Email Us</h3>
            <p><a href="mailto:support@hostmeerkat.co.uk">support@hostmeerkat.co.uk</a></p>
          </div>
          <div class="info-card">
            <div class="info-card-icon"><i class="fa-solid fa-clock"></i></div>
            <h3>Support Hours</h3>
            <p>24/7 expert support<br>Fast response via ticket & email</p>
          </div>
        </div>

        <div class="form-card">
          <h2>Send us a message</h2>
          <p class="form-sub">Fill in the form below and we'll get back to you as soon as possible.</p>

          <div id="formAlert" class="form-alert" role="alert"></div>

          <form id="contactForm" action="contact.php" method="POST" novalidate="">
            <div class="form-group">
              <label for="name">Full Name <span class="req">*</span></label>
              <input type="text" class="form-control-custom" id="name" name="name" placeholder="Your name" required="">
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="req">*</span></label>
              <input type="email" class="form-control-custom" id="email" name="email" placeholder="Your email" required="">
            </div>

            <div class="form-group">
              <label for="phone">WhatsApp / Phone</label>
              <div class="phone-row">
                <select class="form-select-custom" id="countryCode" name="country_code" aria-label="Country code">
                  <option value="+44" selected="">🇬🇧 +44</option>
                  <option value="+91">🇮🇳 +91</option>
                  <option value="+1">🇺🇸 +1</option>
                  <option value="+61">🇦🇺 +61</option>
                  <option value="+49">🇩🇪 +49</option>
                </select>
                <input type="tel" class="form-control-custom" id="phone" name="phone" placeholder="Your number">
              </div>
            </div>

            <div class="form-group">
              <label for="department">Department</label>
              <select class="form-select-custom" id="department" name="department">
                <option value="Sales">Sales</option>
                <option value="Billing">Billing</option>
                <option value="Technical Support">Technical Support</option>
                <option value="General Inquiry">General Inquiry</option>
              </select>
            </div>

            <div class="form-group">
              <label for="message">Message <span class="req">*</span></label>
              <textarea class="form-control-custom" id="message" name="message" placeholder="How can we help you?" required=""></textarea>
            </div>

            <div class="terms-row">
              <input type="checkbox" id="terms" name="terms" value="accepted" required="">
              <label for="terms">
                I agree to the <a href="/terms-of-service" rel="noopener" target="_blank">Terms of Service</a>
                and understand my details will be used to respond to this enquiry.
              </label>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn">
              <i class="fa-solid fa-paper-plane"></i> Send Message
            </button>
          </form>
        </div>

      </div>
    </div>
  </section>

  <section class="footer-section-bg">
    <footer class="py-5 container-md mt-0">
      <div class="container-fluid">
        <div class="row footer_links">
          <div class="col-md-8">
            <div class="row">
              <div class="col-sm-4">
                <h4>Services</h4>
                <ul>
                  <li><a href="/web-hosting">Web Hosting</a></li>
                  <li><a href="/reseller-hosting">Reseller Hosting</a></li>
                </ul>
              </div>
              <div class="col-sm-4">
                <h4>Useful links</h4>
                <ul>
                  <li><a href="https://clients.hostmeerkat.co.uk/login">Client Area</a></li>
                </ul>
              </div>
              <div class="col-sm-4">
                <h4>Company</h4>
                <ul>
                  <li><a href="/about">About us</a></li>
                  <li><a href="/contact.php">Contact us</a></li>
                  <li><a href="/terms-of-service">Terms of Service</a></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-md-4 footer_about">
            <div class="d-flex mb-2">
              <img class="mr-2" src="assets/images/logo.png" alt="">
              <h2 class="mb-0 d-flex align-items-center">Host<span>Meerkat</span></h2>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <div class="footer_bottom py-2 pt-3 pb-3 container-md">
      <div class="container-fluid container-custom">
        <div class="row d-flex justify-content-between">
          <div class="col-lg-6 col-sm-4 d-flex justify-content-between">
            <div class="d-flex align-items-center me-auto footer-right">
              <img src="assets/images/paymethod.png" height="30" alt="Payment methods">
            </div>
          </div>
          <div class="col-lg-6 col-sm-8 d-flex align-items-center">
            <div class="d-flex align-items-center ms-auto footer-left pt-md-0 pt-4">
              <p class="mb-0">© 2026 HostMeerkat.co.uk. All Rights Reserved.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://code.jquery.com/jquery-3.6.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/custom.js"></script>
  <script>
    (function () {
      var params = new URLSearchParams(window.location.search);
      var alertEl = document.getElementById('formAlert');

      // Check URL for PHP success or error redirect and scroll into view
      if (params.get('sent') === '1') {
        alertEl.textContent = 'Thank you! Your message has been sent successfully. We will reply shortly.';
        alertEl.className = 'form-alert form-alert-success is-visible';
        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (window.history.replaceState) {
          window.history.replaceState({}, document.title, window.location.pathname);
        }
      } else if (params.get('error') === '1') {
        alertEl.textContent = 'Sorry, there was an error sending your message. Please try again.';
        alertEl.className = 'form-alert form-alert-error is-visible';
        alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (window.history.replaceState) {
          window.history.replaceState({}, document.title, window.location.pathname);
        }
      }

      var form = document.getElementById('contactForm');
      var submitBtn = document.getElementById('submitBtn');

      form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
          e.preventDefault();
          alertEl.textContent = 'Please fill in all required fields and accept the terms.';
          alertEl.className = 'form-alert form-alert-error is-visible';
          return;
        }
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending…';
      });
    })();
  </script>

</body>
</html>