<?php
session_start();
include '../db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['bid'])){
    header("Location: product.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bid = $_GET['bid'];

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

$booking_query = mysqli_query($conn, "SELECT * FROM booking WHERE bid='$bid'");

if(mysqli_num_rows($booking_query) == 0){
    echo "<script>
            alert('Booking Not Found');
            window.location='product.php';
          </script>";
    exit();
}

$booking = mysqli_fetch_assoc($booking_query);

if(isset($_POST['pay'])){

    $name_on_card = $_POST['name_on_card'];
    $payment_method = $_POST['payment_method'];
    $amount = $booking['total_amount'];
    $payment_status = "Successful";

    $insert = "INSERT INTO payment(
                    bid,
                    users_id,
                    amount,
                    payment_method,
                    payment_status
                )
                VALUES(
                    '$bid',
                    '$user_id',
                    '$amount',
                    '$payment_method',
                    '$payment_status'
                )";

    if(mysqli_query($conn, $insert)){
        echo "<script>
                alert('Payment Successful');
                window.location='dashboard.php';
              </script>";
    } else {
        echo "<script>alert('Payment Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Page</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:linear-gradient(135deg,#4b6cb7,#182848);
            font-family:'Segoe UI',sans-serif;
            min-height:100vh;
            padding:40px;
        }

        .payment-wrapper{
            width:850px;
            margin:auto;
            background:white;
            border-radius:25px;
            padding:40px;
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .payment-title{
            font-size:42px;
            font-weight:800;
            color:#1f2937;
            margin-bottom:10px;
        }

        .subtitle{
            color:#64748b;
            font-size:17px;
            margin-bottom:30px;
        }

        .amount-box{
            background:#eef4ff;
            border-radius:18px;
            padding:25px;
            text-align:center;
            margin-bottom:30px;
        }

        .amount-box p{
            color:#1f2937;
            font-size:18px;
            margin-bottom:10px;
        }

        .amount-box h2{
            color:#2563eb;
            font-size:42px;
            font-weight:800;
        }

        fieldset{
            border:1px solid #dce3ee;
            border-radius:18px;
            padding:25px;
            margin-bottom:25px;
        }

        legend{
            color:#4338ca;
            font-weight:bold;
            font-size:18px;
            padding:0 10px;
        }

        label{
            display:block;
            font-size:17px;
            font-weight:700;
            color:#111827;
            margin-bottom:10px;
        }

        input{
            width:100%;
            height:55px;
            border:1px solid #dce3ee;
            border-radius:12px;
            padding:12px;
            font-size:16px;
            margin-bottom:18px;
            outline:none;
        }

        input:focus{
            border-color:#2563eb;
        }

        .method-box{
            display:flex;
            gap:18px;
        }

        .method{
            flex:1;
            border:1px solid #dce3ee;
            border-radius:12px;
            padding:18px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .method input{
            width:auto;
            height:auto;
            margin:0;
        }

        .btn-pay{
            width:100%;
            height:60px;
            border:none;
            border-radius:14px;
            background:#2563eb;
            color:white;
            font-size:24px;
            font-weight:800;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-pay:hover{
            background:#1d4ed8;
            transform:translateY(-2px);
        }

        @media(max-width:900px){
            .payment-wrapper{
                width:100%;
            }

            .method-box{
                flex-direction:column;
            }
        }
    </style>
</head>

<body>

<div class="payment-wrapper">

    <h1 class="payment-title">Secure Payment</h1>

    <p class="subtitle">
        Enter your payment details below to complete checkout safely and securely.
    </p>

    <div class="amount-box">
        <p>Total Amount</p>
        <h2>₹<?php echo $booking['total_amount']; ?></h2>
    </div>

    <form method="POST">

        <fieldset>
            <legend>Billing Information</legend>

            <label>Name on Card</label>

            <input type="text"
                   name="name_on_card"
                   value="<?php echo isset($user['fname']) ? $user['fname'] : ''; ?>"
                   required>
        </fieldset>

        <fieldset>
            <legend>Payment Method</legend>

            <div class="method-box">

                <label class="method">
                    <input type="radio"
                           name="payment_method"
                           value="Credit Card"
                           checked>
                    Credit Card
                </label>

                <label class="method">
                    <input type="radio"
                           name="payment_method"
                           value="Debit Card">
                    Debit Card
                </label>

                <label class="method">
                    <input type="radio"
                           name="payment_method"
                           value="UPI">
                    UPI
                </label>

            </div>
        </fieldset>

        <fieldset>
            <legend>Card Details</legend>

            <label>Card Number</label>
            <input type="text"
                   placeholder="Enter card number"
                   required>

            <label>Expiry Date</label>
            <input type="text"
                   placeholder="MM/YY"
                   required>

            <label>CVV</label>
            <input type="password"
                   placeholder="Enter CVV"
                   required>
        </fieldset>

        <button type="submit"
                name="pay"
                class="btn-pay">
            Confirm Payment
        </button>

    </form>

</div>

</body>
</html>