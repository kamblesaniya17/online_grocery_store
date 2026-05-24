<?php
require_once "../db.php";

$query = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', Arial, sans-serif;
            background: radial-gradient(circle at top, #e8f7f2 0%, #f6fbff 45%, #eef2f7 100%);
            color: #22303d;
        }

        .navbar {
            background: #1f7a5c;
            box-shadow: 0 12px 30px rgba(31, 122, 93, 0.18);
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

        .page-header {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(22, 40, 56, 0.08);
            padding: 32px 30px;
            margin-top: 34px;
        }

        .page-header h1 {
            color: #114236;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #546775;
            font-size: 1rem;
            margin-bottom: 0;
            line-height: 1.65;
        }

        .card-table {
            border: none;
            border-radius: 24px;
            margin-top: 28px;
            box-shadow: 0 18px 46px rgba(22, 40, 56, 0.08);
        }

        .table thead th {
            background: #1f7a5c;
            color: #ffffff;
            border: 0;
            font-size: 0.95rem;
            letter-spacing: 0.01em;
            text-transform: uppercase;
        }

        .table thead th:first-child {
            border-top-left-radius: 24px;
        }

        .table thead th:last-child {
            border-top-right-radius: 24px;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background: rgba(31, 122, 93, 0.05);
        }

        .table td, .table th {
            vertical-align: middle;
            border-top: 1px solid #edf2f7;
            padding: 1rem 0.85rem;
        }

        .table tbody tr:first-child td {
            border-top: 0;
        }

        .badge-status {
            border-radius: 999px;
            padding: 0.55em 0.95em;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-active {
            background: #d8f2e8;
            color: #1d6d51;
        }

        .badge-inactive {
            background: #fde8e8;
            color: #b02a2a;
        }

        .btn-back,
        .btn-add {
            border-radius: 999px;
            font-weight: 600;
        }

        .btn-add {
            background: linear-gradient(135deg, #2aa878, #1f7a5c);
            border: none;
            color: #fff;
        }

        .btn-add:hover {
            opacity: 0.95;
        }

        .table-responsive {
            overflow-x: auto;
        }

        @media (max-width: 767px) {
            .page-header {
                padding: 24px 20px;
            }

            .page-header h1 {
                font-size: 1.7rem;
            }

            .table td, .table th {
                padding: 0.9rem 0.7rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold">
            <i class="fas fa-users me-2"></i>Admin Panel
        </span>
        <a href="dashboard.php" class="nav-link"> Back
        </a>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h1>Registered Users</h1>
                <p>Review all registered users and their contact details, including name, email, phone, and address.</p>
            </div>
        </div>
    </div>

    <div class="card card-table">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Address</th>
                        <th scope="col">Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php $count = 1; while ($user = mysqli_fetch_assoc($result)): ?>
                            <?php
                            $status = strtolower(trim($user['status'] ?? 'active'));
                            $badgeClass = $status === 'active' ? 'badge-active' : 'badge-inactive';
                            ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['contact_no']); ?></td>
                                <td><?php echo htmlspecialchars($user['addr']); ?></td>
                                <td>
                                    <span class="badge-status <?php echo $badgeClass; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No users found in the database.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>