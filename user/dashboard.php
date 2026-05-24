<?php
session_start();
include __DIR__ . '/../db.php';

if(isset($_POST['feedback_submit'])){

    $name = $_POST['name'];
    $message = $_POST['message'];

    mysqli_query($conn, "INSERT INTO feedback(name,message) VALUES('$name','$message')");

    echo "<script>alert('Feedback Submitted Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4faf2;
            font-family:Arial,sans-serif;
        }

        .navbar{
            background:#0b6b32;
            padding:18px 0;
        }

        .navbar-brand{
            color:white !important;
            font-size:32px;
            font-weight:800;
        }

        .nav-custom{
            color:white !important;
            margin-left:30px;
            font-size:18px;
            font-weight:bold;
            text-decoration:none;
        }

        .hero{
            background:linear-gradient(to right,#dff5d8,#ffffff);
            padding:60px;
            border-radius:25px;
            margin-top:40px;
        }

        .hero h1{
            color:#0b6b32;
            font-size:48px;
            font-weight:800;
        }

        .section-title{
            text-align:center;
            color:#0b6b32;
            font-size:42px;
            font-weight:800;
            margin:50px 0 35px;
        }

        .category-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
        }

        .category-card:hover{
            transform:translateY(-8px);
            box-shadow:0 12px 25px rgba(0,0,0,0.18);
        }

        .category-img{
            height:250px;
            width:100%;
            object-fit:cover;
        }

        .btn-green{
            background:#198754;
            color:white;
            border-radius:10px;
            padding:10px 18px;
            font-weight:bold;
        }

        .btn-green:hover{
            background:#0b6b32;
            color:white;
        }

        .feedback-card{
            border:none;
            border-radius:20px;
            background:white;
            box-shadow:0 8px 20px rgba(0,0,0,0.12);
        }

        textarea{
            height:140px;
            resize:none;
        }

        .footer{
            background:#0b6b32;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:60px;
            font-size:18px;
            font-weight:bold;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            🛒 Grocery Store
        </a>

        <div>
            <a href="dashboard.php" class="nav-custom">Home</a>
            <a href="feedback.php" class="nav-custom">Feedback</a>
             <a href="profile.php" class="nav-custom">profile</a>
              <a href="view_order.php" class="nav-custom">my orders</a>
            <a href="login.php" class="nav-link">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <div class="hero">
        <h1>Fresh Groceries Delivered</h1>
        <p>Choose your category and book products easily.</p>
        <a href="#categories" class="btn btn-green mt-3">Shop Now</a>
    </div>

    <h2 class="section-title" id="categories">
        Shop By Categories
    </h2>

    <div class="row justify-content-center">

        <?php
        $cat_query = mysqli_query($conn, "SELECT * FROM category");

        while($cat = mysqli_fetch_assoc($cat_query)){
        ?>

        <div class="col-md-4 mb-4">
            <div class="card category-card shadow">

                <img src="../uploads/<?php echo $cat['cimage']; ?>"
                     class="category-img">

                <div class="card-body text-center">

                    <h4 class="fw-bold text-success">
                        <?php echo $cat['cname']; ?>
                    </h4>

                    <p class="text-muted">
                        <?php echo $cat['cdescription']; ?>
                    </p>

                    <a href="product.php?cid=<?php echo $cat['cid']; ?>"
                       class="btn btn-green">
                        View Products
                    </a>

                </div>
            </div>
        </div>

        <?php } ?>

    </div>

<div class="footer">
    © 2026 Online Grocery Store
</div>

</body>
</html>