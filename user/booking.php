<?php
session_start();
include __DIR__ . '/../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['pid'])){
    header("Location: product.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pid = $_GET['pid'];

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

$product_query = mysqli_query($conn, "SELECT * FROM product WHERE pid='$pid'");
$product = mysqli_fetch_assoc($product_query);

if(isset($_POST['book'])){

    $customer_name = $_POST['customer_name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $quantity = $_POST['quantity'];

    $total_amount = $product['price'] * $quantity;

    $insert = "INSERT INTO booking(
                user_id, pid, customer_name, mobile, address, quantity, total_amount
               )
               VALUES(
                '$user_id', '$pid', '$customer_name', '$mobile', '$address', '$quantity', '$total_amount'
               )";

    if(mysqli_query($conn, $insert)){
        $bid = mysqli_insert_id($conn);

        echo "<script>
                alert('Booking Confirmed Successfully');
                window.location='payment.php?bid=$bid';
              </script>";
    } else {
        echo "<script>alert('Booking Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Product</title>

    <style>
        *{margin:0;padding:0;box-sizing:border-box}

        body{
            background:#f4faf2;
            font-family:Arial,sans-serif;
            min-height:100vh;
        }

        .page-wrapper{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .booking-layout{
            width:1000px;
            display:flex;
            gap:50px;
        }

        .product-card{
            width:400px;
            background:#22b455;
            border-radius:22px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,0.15);
        }

        .product-img{
            width:100%;
            height:300px;
            object-fit:cover;
        }

        .product-info{
            padding:25px;
            color:white;
        }

        .product-info h2{
            font-size:36px;
            text-transform:capitalize;
        }

        .price{
            font-size:42px;
            font-weight:bold;
            color:#fff36d;
        }

        .form-card{
            width:520px;
            background:white;
            border-radius:22px;
            padding:45px 40px;
            box-shadow:0 15px 35px rgba(0,0,0,0.12);
        }

        .form-card h1{
            text-align:center;
            color:#087036;
            font-size:44px;
            margin-bottom:30px;
        }

        label{
            color:#087036;
            font-size:18px;
            font-weight:bold;
            margin-bottom:8px;
            display:block;
        }

        input, textarea{
            width:100%;
            border:2px solid #c6e8cb;
            border-radius:12px;
            padding:15px;
            font-size:17px;
            margin-bottom:22px;
            outline:none;
        }

        input{height:58px}

        textarea{
            height:120px;
            resize:none;
        }

        .btn-book{
            width:100%;
            height:65px;
            border:none;
            border-radius:14px;
            background:#22b455;
            color:white;
            font-size:22px;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-book:hover{
            background:#087036;
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="booking-layout">

        <div class="product-card">
            <img src="../uploads/<?php echo $product['image']; ?>" class="product-img">

            <div class="product-info">
                <h2><?php echo $product['pname']; ?></h2>
                <p><?php echo $product['pdescription']; ?></p>
                <div class="price">₹<?php echo $product['price']; ?></div>
            </div>
        </div>

        <div class="form-card">

            <h1>Book Product</h1>

            <form method="POST">

                <label>Customer Name</label>
                <input type="text"
                       name="customer_name"
                       value="<?php echo $user['name']; ?>"
                       readonly>

                <label>Mobile Number</label>
                <input type="text"
                       name="mobile"
                       placeholder="Enter mobile number"
                       required>

                <label>Delivery Address</label>
                <textarea name="address"
                          placeholder="Enter full delivery address"
                          required></textarea>

                <label>Quantity</label>
                <input type="number"
                       name="quantity"
                       min="1"
                       value="1"
                       required>

                <button type="submit"
                        name="book"
                        class="btn-book">
                    Confirm Booking
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>