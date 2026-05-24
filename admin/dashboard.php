<?php
include "../db.php";

$category_count = 0;
$product_count = 0;
$user_count = 0;

$category_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM category");
if ($category_result) {
    $category_count = mysqli_fetch_assoc($category_result)['total'];
}
$product_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM product");
if ($product_result) {
    $product_count = mysqli_fetch_assoc($product_result)['total'];
}
$user_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
if ($user_result) {
    $user_count = mysqli_fetch_assoc($user_result)['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', Arial, sans-serif;
            background: radial-gradient(circle at top, #ebf7f2 0%, #f7fbff 50%, #f1f5f9 100%);
            color: #263142;
        }

        .navbar {
            background: #1d785a;
            box-shadow: 0 12px 28px rgba(29, 120, 90, 0.18);
        }

        .navbar-brand {
            font-size: 1.4rem;
            letter-spacing: 0.04em;
        }
        
        .navbar .nav-link {
            color: rgba(255, 255, 255, 0.92) !important;
            font-size: 1rem;
            font-weight: 600;
            transition: color 0.25s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus {
            color: #def6dd !important;
        }

        .dashboard-hero {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 24px 60px rgba(22, 40, 60, 0.08);
            padding: 38px 34px;
            margin-top: 36px;
        }

        .dashboard-hero h2 {
            color: #124737;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 12px;
        }

        .dashboard-hero p {
            color: #566978;
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .dashboard-grid {
            margin-top: 32px;
        }

        .action-card {
            border: none;
            border-radius: 26px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), #ffffff);
        }

        .action-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 26px 44px rgba(29, 120, 90, 0.16);
        }

        .action-card .card-body {
            padding: 34px 30px;
        }

        .action-card .card-icon {
            width: 68px;
            height: 68px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: rgba(29, 120, 90, 0.14);
            color: #1d785a;
            margin-bottom: 22px;
            font-size: 1.55rem;
        }

        .action-card h3,
        .action-card h2 {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .action-card p {
            color: #5f6f80;
            margin-bottom: 24px;
            line-height: 1.7;
        }

        .btn-custom {
            border-radius: 999px;
            padding: 12px 28px;
            font-weight: 600;
            letter-spacing: 0.02em;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        .btn-success.btn-custom {
            background: linear-gradient(135deg, #2eb17e, #1d785a);
            border: none;
            color: #fff;
        }

        .btn-primary.btn-custom {
            background: linear-gradient(135deg, #3c71f2, #1a4ac4);
            border: none;
            color: #fff;
        }

        .btn-secondary.btn-custom {
            background: linear-gradient(135deg, #7f8fa4, #5d6f82);
            border: none;
            color: #fff;
        }

        .btn-custom:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }

        @media (max-width: 767px) {
            .dashboard-hero {
                padding: 26px 20px;
            }

            .action-card .card-body {
                padding: 28px 22px;
            }

            .action-card .card-icon {
                width: 60px;
                height: 60px;
            }

            .action-card h3,
            .action-card h2 {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold">
            <i class="fas fa-leaf me-2"></i>Admin Dashboard
        </span>
         <a href="alogin.php" class="nav-link">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="dashboard-hero">
        <h2>Welcome back, Admin</h2>
        <p>Manage your grocery categories and products with a fast, modern admin interface.</p>
    </div>

    <div class="row dashboard-grid g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card action-card shadow-sm">
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Add Category</h3>
                    <p>Create grocery product categories with image and description for better store organization.</p>
                    <a href="add_category.php"
                       class="btn btn-success btn-custom">
                        Add Category
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card action-card shadow-sm">
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3>Add Product</h3>
                    <p>Add new products, upload images, set pricing, and keep your inventory up to date.</p>
                    <a href="add_product.php"
                       class="btn btn-primary btn-custom">
                        Add Product
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card action-card shadow-sm">
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>View Users</h3>
                    <p>See registered users, manage accounts, and review user activity.</p>
                    <a href="view_users.php"
                       class="btn btn-secondary btn-custom">
                        View Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>