<?php
session_start();
include __DIR__ . '/../db.php';

$message = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];

    $sql = "INSERT INTO feedback(name, contact, email, feedback)
            VALUES('$name', '$contact', '$email', '$feedback')";

    if(mysqli_query($conn, $sql)){
        $message = "Feedback Submitted Successfully!";
    } else {
        $message = "Feedback Not Submitted!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#eef8ec;
            font-family:Arial, sans-serif;
        }

        .feedback-box{
            width:550px;
            background:white;
            margin:60px auto;
            border-radius:20px;
            box-shadow:0 12px 30px rgba(0,0,0,0.18);
            overflow:hidden;
        }

        .feedback-header{
            background:#198754;
            color:white;
            text-align:center;
            padding:30px;
        }

        .feedback-header h1{
            font-size:36px;
        }

        .feedback-body{
            padding:35px;
        }

        .message{
            background:#d1f7dc;
            color:#0b6b32;
            padding:12px;
            border-radius:10px;
            text-align:center;
            font-weight:bold;
            margin-bottom:20px;
        }

        label{
            color:#0b6b32;
            font-weight:bold;
            margin-bottom:8px;
            display:block;
        }

        input,
        textarea{
            width:100%;
            padding:14px;
            margin-bottom:18px;
            border:1px solid #b7dfbb;
            border-radius:10px;
            font-size:16px;
        }

        textarea{
            height:130px;
            resize:none;
        }

        button{
            width:100%;
            background:#198754;
            color:white;
            border:none;
            padding:14px;
            border-radius:12px;
            font-size:20px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#0b6b32;
        }
    </style>
</head>

<body>

<div class="feedback-box">

    <div class="feedback-header">
        <h1>Feedback Form</h1>
        <p>Share your experience with us</p>
    </div>

    <div class="feedback-body">

        <?php if($message != ""){ ?>
            <div class="message">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <label>Name</label>
            <input type="text"
                   name="name"
                   placeholder="Enter your name"
                   required>

            <label>Contact</label>
            <input type="text"
                   name="contact"
                   placeholder="Enter contact number"
                   required>

            <label>Email</label>
            <input type="email"
                   name="email"
                   placeholder="Enter email"
                   required>

            <label>Feedback</label>
            <textarea name="feedback"
                      placeholder="Write your feedback"
                      required></textarea>

            <button type="submit" name="submit">
                Submit Feedback
            </button>

        </form>

    </div>

</div>

</body>
</html>