<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Online Grocery Store - Home</title>

  <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    :root {
      --primary: #2e7d32;
      --surface: #f4fbf4;
      --text: #1f4d2a;
      --shadow: 0 24px 50px rgba(31, 77, 42, 0.12);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      overflow-x: hidden;
      scrollbar-width: none;
      -ms-overflow-style: none;
    }

    html::-webkit-scrollbar {
      width: 0;
      height: 0;
    }

    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: var(--text);
      background: var(--surface);
      overflow-x: hidden;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 99;
      background: var(--primary);
      color: #fff;
      padding: 1rem 1.5rem;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    .nav-container {
      max-width: 1160px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .brand {
      font-size: 1.9rem;
      font-weight: 800;
      letter-spacing: 0.02em;
    }

    .menu {
      display: flex;
      flex-wrap: wrap;
      gap: 0.7rem;
    }

    .menu a {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      padding: 0.65rem 1rem;
      border-radius: 999px;
      transition: background 0.25s ease, transform 0.2s ease;
    }

    .menu a:hover,
    .menu a.active {
      background: rgba(255, 255, 255, 0.18);
      transform: translateY(-1px);
    }

    .hero {
      flex: 1 0 auto;
      background-image:
        linear-gradient(180deg, rgba(15, 47, 24, 0.65), rgba(15, 47, 24, 0.65)),
        url("./Images/background image.jpg");
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      display: flex;
      align-items: center;
      padding: 4rem 1.5rem;
    }

    .hero-content {
      max-width: 640px;
      color: #fff;
    }

    .hero-content h1 {
      font-size: clamp(2.8rem, 5vw, 4.4rem);
      font-weight: 700;
      line-height: 1.05;
      margin-bottom: 1.2rem;
    }

    .hero-content p {
      font-size: 1.5rem;
      line-height: 1.8;
      margin-bottom: 0;
      color: #d9eadf;
      max-width: 680px;
    }

    footer {
      background: var(--primary);
      color: #eef7ec;
      padding: 1.4rem 1.5rem;
      text-align: center;
      font-size: 0.95rem;
      margin-top: auto;
    }

    footer a {
      color: #dff6dc;
      text-decoration: none;
    }

    footer a:hover {
      text-decoration: underline;
    }

    @media (max-width: 900px) {
      .nav-container {
        flex-direction: column;
        align-items: flex-start;
      }

      .hero {
        padding: 3.5rem 1.2rem;
      }
    }

    @media (max-width: 640px) {
      .hero {
        padding: 3rem 1rem;
      }

      .hero-content h1 {
        font-size: 2.6rem;
      }

      .menu a {
        padding: 0.55rem 0.85rem;
      }
    }
  </style>
</head>

<body>
  <nav class="topbar">
    <div class="nav-container">
      <div class="brand">
        <i class="fas fa-shopping-cart"></i> Grocery Store
      </div>
      <div class="menu">
        <a class="active" href="index.php">Home</a>
        <a href="./user/login.php">User</a>
        <a href="./registration.php">Register</a>
        <a href="./admin/alogin.php">Admin</a>
      </div>
    </div>
  </nav>

  <section class="hero">
    <div class="hero-content">
      <h1>Fresh groceries delivered fast and easy</h1>
      <p>Browse our selection, place your order, and get fresh produce, dairy, and pantry essentials delivered right to your door.</p>
    </div>
  </section>

  <footer>
    <p>
      &copy; 2023 Online Grocery Store. All rights reserved. |
      <a href="contact.php">Contact Us</a> |
      <a href="about.php">About</a>
    </p>
  </footer>

  <script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>