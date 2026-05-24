<?php
session_start();
include __DIR__ . '/../db.php';

$cid = isset($_GET['cid']) ? $_GET['cid'] : '';

if($cid == ''){
    header("Location: dashboard.php");
    exit();
}

$product_query = mysqli_query($conn, "SELECT * FROM product WHERE cid='$cid'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4faf2;
            font-family:Arial, sans-serif;
        }

        .navbar{
            background:#0b6b32;
            padding:18px 0;
        }

        .navbar-brand{
            color:white !important;
            font-size:30px;
            font-weight:bold;
            text-decoration:none;
        }

        .title{
            text-align:center;
            color:#0b6b32;
            font-size:45px;
            font-weight:bold;
            margin:45px 0 35px;
        }

        .product-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            background:white;
            box-shadow:0 8px 22px rgba(0,0,0,0.15);
            transition:0.3s;
        }

        .product-card:hover{
            transform:translateY(-8px);
            box-shadow:0 12px 28px rgba(0,0,0,0.2);
        }

        .product-img{
            width:100%;
            height:250px;
            object-fit:cover;
        }

        .product-body{
            padding:25px;
            text-align:center;
        }

        .product-name{
            color:#0b6b32;
            font-size:28px;
            font-weight:bold;
            text-transform:capitalize;
        }

        .product-desc{
            color:#555;
            font-size:17px;
            margin:12px 0;
            min-height:50px;
        }

        .price{
            color:#198754;
            font-size:30px;
            font-weight:bold;
            margin-bottom:18px;
        }

        .btn-book{
            background:#198754;
            color:white;
            border:none;
            border-radius:10px;
            padding:12px;
            width:100%;
            font-size:18px;
            font-weight:bold;
            text-decoration:none;
            display:block;
        }

        .btn-book:hover{
            background:#0b6b32;
            color:white;
        }

        .footer{
            background:#0b6b32;
            color:white;
            text-align:center;
            padding:18px;
            margin-top:60px;
            font-weight:bold;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand">
            🛒 Grocery Store
        </a>
    </div>
</nav>

<div class="container">

    <h1 class="title">Available Products</h1>

    <div class="row">

        <?php
        if(mysqli_num_rows($product_query) > 0){

            while($product = mysqli_fetch_assoc($product_query)){
        ?>

        <div class="col-md-4 mb-4">
            <div class="product-card">

                <img src="../uploads/<?php echo $product['image']; ?>"
                     class="product-img"
                     alt="Product Image">

                <div class="product-body">

                    <div class="product-name">
                        <?php echo $product['pname']; ?>
                    </div>

                    <div class="product-desc">
                        <?php echo $product['pdescription']; ?>
                    </div>

                    <div class="price">
                        ₹<?php echo $product['price']; ?>
                    </div>

                    <a href="booking.php?pid=<?php echo $product['pid']; ?>"
                       class="btn-book">
                        Book Now
                    </a>

                </div>
            </div>
        </div>

        <?php
            }

        } else {
            echo "<h3 class='text-center text-danger'>No Products Found</h3>";
        }
        ?>

    </div>

</div>

<div class="footer">
    © 2026 Online Grocery Store
</div>

</body>
</html>