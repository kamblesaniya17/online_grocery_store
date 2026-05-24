<?php
session_start();
include '../db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {

        $error = "Username and password are required!";

    } else {

        // Query database
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);

        if (!$stmt) {
            die("Prepare Failed: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            $password_valid = false;

            // Check hashed password
            if (password_verify($password, $user['password'])) {

                $password_valid = true;

            }
            // Check plain password
            elseif ($password === $user['password']) {

                $password_valid = true;
            }

            if ($password_valid) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['fname'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Invalid Password!";
            }

        } else {

            $error = "Username not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Grocery Store - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #dff5dc, #f4fff3);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1f4d2a;
        }

        .login-container {
            width: 430px;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
            animation: fadeIn 0.7s ease;
        }

        .login-header {
            background: linear-gradient(135deg, #0b6b32, #22b455);
            padding: 35px;
            text-align: center;
            color: white;
        }

        .login-header h1 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .login-header p {
            font-size: 15px;
            opacity: 0.9;
        }

        .login-body {
            padding: 35px;
        }

        .form-label {
            font-weight: 700;
            color: #0b6b32;
            margin-bottom: 8px;
        }

        .form-control {
            height: 55px;
            border-radius: 14px;
            border: 1px solid #c7dfc7;
            font-size: 16px;
            padding-left: 15px;
        }

        .form-control:focus {
            border-color: #22b455;
            box-shadow: 0 0 0 0.2rem rgba(34, 180, 85, 0.15);
        }

        .password-box {
            position: relative;
        }

        .password-box i {
            position: absolute;
            top: 18px;
            right: 18px;
            color: #666;
            cursor: pointer;
            font-size: 18px;
        }

        .btn-login {
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #198754, #22b455);
            color: white;
            font-size: 20px;
            font-weight: 700;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #0b6b32, #198754);
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 15px;
        }

        .footer-text a {
            color: #0b6b32;
            font-weight: 700;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>

<body>

<div class="login-container">

    <div class="login-header">
        <h1>Login</h1>
        <p>Online Grocery Store</p>
    </div>

    <div class="login-body">

        <?php if (!empty($error)): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text"
                       id="username"
                       name="username"
                       class="form-control"
                       placeholder="Enter your username"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div class="password-box">
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>
                    <i class="fa-solid fa-eye-slash" id="togglePassword"></i>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Login
            </button>
        </form>

        <div class="footer-text">
            Don't have an account?
            <a href="../registration.php">Register here</a>
        </div>

    </div>
</div>

<script src="../bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    if (togglePassword && password) {
        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
</script>

</body>
</html>