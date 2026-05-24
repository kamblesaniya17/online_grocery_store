<?php
include '../db.php';

/* INSERT PRODUCT */
if(isset($_POST['insert'])){

    $pname = $_POST['pname'];
    $pdescription = $_POST['pdescription'];
    $cid = $_POST['cid'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp, "../uploads/".$image);

    $sql = "INSERT INTO product(pname, pdescription, cid, image, price)
            VALUES('$pname', '$pdescription', '$cid', '$image', '$price')";

    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Product Added Successfully');</script>";
    } else {
        echo "<script>alert('Product Not Added');</script>";
    }
    
}

/* UPDATE PRODUCT */
if(isset($_POST['update'])){

    $pid = $_POST['pid'];
    $pname = $_POST['pname'];
    $pdescription = $_POST['pdescription'];
    $cid = $_POST['cid'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if($pid == ""){
        echo "<script>alert('Please enter Product ID for update');</script>";
    } else {

        if($image != ""){
            move_uploaded_file($tmp, "../uploads/".$image);

            $sql = "UPDATE product SET
                    pname='$pname',
                    pdescription='$pdescription',
                    cid='$cid',
                    image='$image',
                    price='$price'
                    WHERE pid='$pid'";
        } else {
            $sql = "UPDATE product SET
                    pname='$pname',
                    pdescription='$pdescription',
                    cid='$cid',
                    price='$price'
                    WHERE pid='$pid'";
        }

        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Product Updated Successfully');</script>";
        } else {
            echo "<script>alert('Product Not Updated');</script>";
        }
    }
}

/* DELETE PRODUCT */
if(isset($_POST['delete'])){

    $pid = $_POST['pid'];

    if($pid == ""){
        echo "<script>alert('Please enter Product ID for delete');</script>";
    } else {

        $sql = "DELETE FROM product WHERE pid='$pid'";

        if(mysqli_query($conn, $sql)){
            echo "<script>alert('Product Deleted Successfully');</script>";
        } else {
            echo "<script>alert('Product Not Deleted');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:linear-gradient(135deg,#e9f7e7,#d7f0d4);
            font-family:'Segoe UI',sans-serif;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            overflow:hidden;
        }

        .main-box{
            width:850px;
            background:linear-gradient(145deg,#3cab47,#2e9138);
            padding:35px 40px;
            border-radius:25px;
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
            color:white;
        }

        .title{
            text-align:center;
            font-size:42px;
            font-weight:bold;
            margin-bottom:28px;
            text-shadow:2px 2px 6px rgba(0,0,0,0.35);
        }

        .title i{
            background:white;
            color:#36a241;
            border-radius:50%;
            padding:10px;
            font-size:22px;
            margin-right:12px;
        }

        .form-row{
            margin-bottom:18px;
        }

        label{
            font-size:18px;
            font-weight:600;
            color:#f8fff8;
            margin-top:8px;
        }

        label i{
            margin-right:10px;
        }

        .form-control{
            height:48px;
            border:none;
            border-radius:12px;
            font-size:17px;
            padding-left:15px;
        }

        textarea.form-control{
            height:95px;
            resize:none;
            padding-top:12px;
        }

        .btn-row{
            display:flex;
            justify-content:space-between;
            gap:18px;
            margin-top:25px;
        }

        .btn-custom{
            flex:1;
            border:none;
            border-radius:15px;
            padding:13px;
            font-size:20px;
            font-weight:bold;
            color:white;
            transition:0.3s;
        }

        .btn-custom:hover{
            transform:translateY(-3px);
            opacity:0.95;
        }

        .btn-insert{
            background:#0d6efd;
        }

        .btn-update{
            background:#1db954;
        }

        .btn-delete{
            background:#dc3545;
        }
    </style>
</head>

<body>

<div class="main-box">

    <h1 class="title">
        <i class="fa-solid fa-plus"></i>
        Add Product
    </h1>

    <form method="POST" enctype="multipart/form-data">

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-hashtag"></i>
                    Product ID:
                </label>
            </div>

            <div class="col-md-8">
                <input type="number"
                       name="pid"
                       class="form-control"
                       placeholder="Only for Update/Delete">
            </div>
        </div>

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-tag"></i>
                    Product Name:
                </label>
            </div>

            <div class="col-md-8">
                <input type="text"
                       name="pname"
                       class="form-control"
                       placeholder="e.g., Fresh Apples">
            </div>
        </div>

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-align-left"></i>
                    Product Description:
                </label>
            </div>

            <div class="col-md-8">
                <textarea name="pdescription"
                          class="form-control"
                          placeholder="e.g., Fresh and organic"></textarea>
            </div>
        </div>

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-list"></i>
                    Category:
                </label>
            </div>

            <div class="col-md-8">
                <select name="cid" class="form-control">
                    <option value="">Select Category</option>

                    <?php
                    $cat_query = mysqli_query($conn, "SELECT * FROM category");

                    while($cat = mysqli_fetch_assoc($cat_query)){
                    ?>
                        <option value="<?php echo $cat['cid']; ?>">
                            <?php echo $cat['cname']; ?>
                        </option>
                    <?php } ?>

                </select>
            </div>
        </div>

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    Price:
                </label>
            </div>

            <div class="col-md-8">
                <input type="number"
                       name="price"
                       class="form-control"
                       placeholder="e.g., 100">
            </div>
        </div>

        <div class="row form-row">
            <div class="col-md-4">
                <label>
                    <i class="fa-solid fa-image"></i>
                    Image:
                </label>
            </div>

            <div class="col-md-8">
                <input type="file"
                       name="image"
                       class="form-control">
            </div>
        </div>

        <div class="btn-row">

            <button type="submit"
                    name="insert"
                    class="btn-custom btn-insert">
                <i class="fa-solid fa-plus"></i>
                Insert
            </button>

            <button type="submit"
                    name="update"
                    class="btn-custom btn-update">
                <i class="fa-solid fa-pen-to-square"></i>
                Update
            </button>

            <button type="submit"
                    name="delete"
                    class="btn-custom btn-delete">
                <i class="fa-solid fa-trash"></i>
                Delete
            </button>

        </div>

    </form>

</div>

</body>
</html>