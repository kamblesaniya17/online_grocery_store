<?php
include __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $addr = mysqli_real_escape_string($conn, $_POST['addr']);
    $contact_no = mysqli_real_escape_string($conn, $_POST['contact_no']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Server-side validation
    if (!preg_match('/^\d{10}$/', $contact_no)) {
        echo "<script>alert('Contact number must be exactly 10 digits.'); window.history.back();</script>";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.'); window.history.back();</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (name, addr, contact_no, gender, email, username, password) 
            VALUES 
            ('$name', '$addr', '$contact_no', '$gender', '$email', '$username', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Registration Successful!');
                window.location.href='user/login.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Error: Unable to register. Please try again.');
                window.history.back();
              </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Registration</title>

  <link rel="stylesheet" href="bootstrap.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    :root {
      --primary: #2e7d32;
      --primary-dark: #1b4f16;
      --surface: #f3faf3;
      --card: rgba(255, 255, 255, 0.92);
      --text: #1f4d2a;
      --muted: #5b6d59;
      --shadow: 0 20px 50px rgba(46, 125, 50, 0.15);
      --error: #d9534f;
    }

    * { box-sizing: border-box; }
    html { overflow-x: hidden; }
    body {
      margin: 0; min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #edf8ef 0%, #d4efd7 100%);
      color: var(--text);
    }

    .page-wrapper {
      display: flex; align-items: center; justify-content: center;
      min-height: 100vh; padding: 30px 15px;
    }

    .form-card {
      width: 100%; max-width: 620px;
      background: var(--card); border-radius: 24px; padding: 36px;
      box-shadow: var(--shadow); border: 1px solid rgba(46,125,50,0.12);
    }

    .form-card h1 { margin: 0 0 20px; font-size: 2rem; color: var(--primary-dark); text-align: center; }
    .form-label { display: inline-block; margin-bottom: 8px; font-weight: 700; color: var(--primary-dark); }
    .form-control {
      border-radius: 12px; border: 1px solid #cfe6d0; padding: 12px 14px;
      box-shadow: inset 0 1px 4px rgba(0,0,0,0.05); width: 100%;
    }

    .form-control:focus {
      outline: none; border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(46,125,50,0.12);
    }

    .form-check { margin-bottom: 12px; }
    .form-check-input { margin-top: 3px; }
    .form-check-label { margin-left: 10px; color: var(--text); font-weight: 600; }

    .btn-submit {
      width: 100%; padding: 14px; border: none; border-radius: 14px;
      background: var(--primary); color: #fff; font-size: 1rem; font-weight: 700;
      cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-submit:hover {
      background: var(--primary-dark); transform: translateY(-2px);
      box-shadow: 0 14px 26px rgba(46,125,50,0.25);
    }

    .helper-text { text-align: center; margin-top: 16px; color: var(--muted); font-size: 0.95rem; }
    .helper-text a { color: var(--primary-dark); text-decoration: none; font-weight: 700; }
    .helper-text a:hover { text-decoration: underline; }

    /* Password toggle styles */
    .password-wrapper { position: relative; display: block; }
    .password-wrapper .toggle-password {
      position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
      background: transparent; border: none; color: var(--muted);
      cursor: pointer; padding: 6px; border-radius: 8px; font-size: 1.05rem;
    }
    .password-wrapper .toggle-password:focus { outline: none; box-shadow: none; }

    .error-text {
      color: var(--error);
      font-size: 0. ninerem;
      margin-top: 6px;
      display: none;
    }
    .error-text.visible { display: block; }

    @media (max-width: 575px) {
      .form-card { padding: 28px 20px; }
    }
  </style>
</head>

<body>
  <div class="page-wrapper">
    <form method="POST" action="registration.php" class="form-card" id="regForm" novalidate>
      <h1><i class="fas fa-user-plus"></i> Register</h1>

      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="name" placeholder="Enter your full name" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input type="text" class="form-control" name="addr" id="addr" placeholder="Enter your address" required />
      </div>

      <div class="mb-3">
        <label class="form-label">Contact No</label>
        <input type="tel" class="form-control" name="contact_no" id="contact_no" placeholder="Enter contact number (10 digits)" required />
        <div class="error-text" id="contactError">Contact number must be exactly 10 digits.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Gender</label>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="gender" value="Male" id="genderMale" required />
          <label class="form-check-label" for="genderMale">Male</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="gender" value="Female" id="genderFemale" />
          <label class="form-check-label" for="genderFemale">Female</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="gender" value="Other" id="genderOther" />
          <label class="form-check-label" for="genderOther">Other</label>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required />
        <div class="error-text" id="emailError">Please enter a valid email address.</div>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" name="username" id="username" placeholder="Choose a username" required />
      </div>

      <div class="mb-4">
        <label class="form-label">Password</label>
        <div class="password-wrapper">
          <input type="password" class="form-control" name="password" id="password" placeholder="Create a password" required />
          <button type="button" class="toggle-password" id="togglePassword" aria-label="Show password">
            <i class="fas fa-eye-slash" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit" name="register">
        <i class="fas fa-check-circle"></i> Register
      </button>

      <p class="helper-text">
        Already have an account?
        <a href="user/login.php">Login here</a>
      </p>
    </form>
  </div>

  <script>
    // Password toggle
    (function () {
      const toggle = document.getElementById('togglePassword');
      const pwd = document.getElementById('password');
      if (toggle && pwd) {
        toggle.addEventListener('click', function () {
          const isPassword = pwd.type === 'password';
          pwd.type = isPassword ? 'text' : 'password';
          const icon = this.querySelector('i');
          if (icon) {
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
          }
          this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
      }
    })();

    // Client-side validation
    (function () {
      const form = document.getElementById('regForm');
      const contact = document.getElementById('contact_no');
      const email = document.getElementById('email');
      const contactError = document.getElementById('contactError');
      const emailError = document.getElementById('emailError');

      function validateContact() {
        const val = (contact.value || '').trim();
        const ok = /^\d{10}$/.test(val);
        contactError.classList.toggle('visible', !ok);
        return ok;
      }

      function validateEmail() {
        const val = (email.value || '').trim();
        // basic email validation
        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        emailError.classList.toggle('visible', !ok);
        return ok;
      }

      contact.addEventListener('input', validateContact);
      email.addEventListener('input', validateEmail);

      form.addEventListener('submit', function (e) {
        const contactOk = validateContact();
        const emailOk = validateEmail();

        if (!contactOk || !emailOk) {
          e.preventDefault();
          // focus first invalid field
          if (!contactOk) contact.focus();
          else if (!emailOk) email.focus();
        }
      });
    })();
  </script>
</body>
</html>