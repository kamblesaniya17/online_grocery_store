<?php
include __DIR__ . '/../db.php';

// Insert category
if (isset($_POST['insert'])) {
    $cid = trim($_POST['cid']);
    $cname = trim($_POST['cname']);
    $cdescription = trim($_POST['cdescription']);

    if ($cid === '' || !ctype_digit($cid)) {
        echo "<script>alert('Please enter a valid numeric category id.');</script>";
    } elseif (!isset($_FILES['cimage']) || $_FILES['cimage']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('Please select a valid category image.');</script>";
    } else {
        $uploadDir = __DIR__ . '/../uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = basename($_FILES['cimage']['name']);
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($extension, $allowedExtensions)) {
            echo "<script>alert('Only JPG, JPEG, PNG, GIF, and WEBP images are allowed.');</script>";
        } else {
            $cimage = uniqid('category_', true) . '.' . $extension;
            $tmp = $_FILES['cimage']['tmp_name'];

            if (move_uploaded_file($tmp, $uploadDir . $cimage)) {
                    $stmt = mysqli_prepare($conn, "INSERT INTO category (cid, cname, cdescription, cimage) VALUES (?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "isss", $cid, $cname, $cdescription, $cimage);
                if (mysqli_stmt_execute($stmt)) {
                    echo "<script>alert('Category Inserted');</script>";
                } else {
                    echo "<script>alert('Database Error: " . addslashes(mysqli_error($conn)) . "');</script>";
                }

                mysqli_stmt_close($stmt);
            } else {
                echo "<script>alert('Image upload failed.');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Category - Online Grocery Store</title>
    <link rel="stylesheet" href="../bootstrap.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .div1 {
            width: 100%;
            max-width: 700px;
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
            margin: 20px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: white;
            animation: fadeIn 0.8s ease-in-out;
        }

        h1 {
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #ff9800;
            box-shadow: 0 0 10px rgba(255, 152, 0, 0.5);
        }

        label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #e8f5e8;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 5px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-primary { background-color: #007bff; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .btn-info { background-color: #17a2b8; }

        .label-icon::before {
            content: "\f02b";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            margin-right: 8px;
        }

        .row.text-center .col-sm-3 {
            padding: 0 5px;
        }

        label.label-icon {
            font-size: 20px;
        }

        button.btn.btn-primary.btn-block,
        button.btn.btn-success.btn-block,
        button.btn.btn-danger.btn-block,
        button.btn.btn-info.btn-block {
            font-size: 23px;
            border-radius: 15px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <div class="div1">
            <h1 class="text-center"><i class="fas fa-plus-circle"></i> Add Category</h1>
            <br>

            <div class="row mb-3">
                <div class="col-sm-4">
                    <label class="label-icon" for="cid">Category Id:</label>
                </div>
                <div class="col-sm-8">
                    <input type="text" id="cid" name="cid" placeholder="enter category id" inputmode="numeric" pattern="\d*" title="Please enter numeric category id" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-4">
                    <label class="label-icon" for="cname">Category Name:</label>
                </div>
                <div class="col-sm-8">
                    <input type="text" id="cname" name="cname" placeholder="e.g., Fruits & Vegetables" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-4">
                    <label class="label-icon" for="cdescription">Category Description:</label>
                </div>
                <div class="col-sm-8">
                    <textarea id="cdescription" name="cdescription" placeholder="e.g., Fresh produce and greens" class="form-control" rows="3" required></textarea>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-sm-4">
                    <label class="label-icon" for="cimage">Image:</label>
                </div>
                <div class="col-sm-8">
                    <input type="file" id="cimage" name="cimage" accept="image/*" class="form-control" required>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-sm-3 col-6">
                    <button type="submit" class="btn btn-primary btn-block" name="insert" id="insert">
                        <i class="fas fa-plus"></i> Insert
                    </button>
                </div>
                
    </form>
</body>
</html>