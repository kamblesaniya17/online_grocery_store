<?php
session_start();
include __DIR__ . '/../db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if($password == $row['password']){

            $_SESSION['admin_id'] = $row['id'];

            echo "<script>
                    alert('Login Successful');
                    window.location='dashboard.php';
                  </script>";

        }else{

            echo "<script>alert('Invalid Password');</script>";
        }

    }else{

        echo "<script>alert('Invalid Username');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background:linear-gradient(135deg,#dff5dc,#f4fff3);

    font-family:'Segoe UI',sans-serif;
}

.login-container{

    width:430px;

    background:white;

    border-radius:25px;

    overflow:hidden;

    box-shadow:0 20px 45px rgba(0,0,0,0.18);

    animation:fadeIn 0.7s ease;
}

.login-header{

    background:linear-gradient(135deg,#0b6b32,#22b455);

    padding:35px;

    text-align:center;

    color:white;
}

.login-header h1{

    font-size:38px;

    font-weight:800;

    margin-bottom:5px;
}

.login-header p{

    font-size:15px;

    opacity:0.9;
}

.login-body{

    padding:35px;
}

.form-label{

    font-weight:700;

    color:#0b6b32;

    margin-bottom:8px;
}

.form-control{

    height:55px;

    border-radius:14px;

    border:1px solid #c7dfc7;

    font-size:16px;

    padding-left:15px;
}

.form-control:focus{

    border-color:#22b455;

    box-shadow:0 0 0 0.2rem rgba(34,180,85,0.15);
}

.password-box{

    position:relative;
}

.password-box i{

    position:absolute;

    top:18px;

    right:18px;

    color:#666;

    cursor:pointer;

    font-size:18px;
}

.btn-login{

    width:100%;

    height:55px;

    border:none;

    border-radius:14px;

    background:linear-gradient(135deg,#198754,#22b455);

    color:white;

    font-size:20px;

    font-weight:700;

    margin-top:10px;

    transition:0.3s;
}

.btn-login:hover{

    transform:translateY(-2px);

    background:linear-gradient(135deg,#0b6b32,#198754);
}

.footer-text{

    text-align:center;

    margin-top:20px;

    color:#888;

    font-size:14px;
}

@keyframes fadeIn{

    from{
        opacity:0;
        transform:translateY(20px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>

</head>

<body>

<div class="login-container">

    <div class="login-header">

        <h1>Admin Login</h1>

        <p>Online Grocery Store Management</p>

    </div>

    <div class="login-body">

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Username
                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Enter Username"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password
                </label>

                <div class="password-box">

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Enter Password"
                           required>

                    <i class="fa-solid fa-eye-slash"
                       id="togglePassword"></i>

                </div>

            </div>

            <button type="submit"
                    name="login"
                    class="btn-login">

                Login

            </button>

        </form>

        <div class="footer-text">

            Secure Admin Access

        </div>

    </div>

</div>

<script>

const togglePassword =
document.querySelector('#togglePassword');

const password =
document.querySelector('#password');

togglePassword.addEventListener('click', function () {

    const type = password.getAttribute('type') === 'password'
        ? 'text'
        : 'password';

    password.setAttribute('type', type);

    this.classList.toggle('fa-eye');

    this.classList.toggle('fa-eye-slash');
});

</script>

</body>
</html>