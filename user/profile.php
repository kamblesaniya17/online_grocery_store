<?php
session_start();
include __DIR__ . '/../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

$orders_query = mysqli_query($conn,
    "SELECT b.bid, b.quantity, b.total_amount, b.mobile, b.address, p.pname
     FROM booking b
     LEFT JOIN product p ON b.pid = p.pid
     WHERE b.user_id = '$user_id'
     ORDER BY b.bid DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #0f724f;
            --surface: #ffffff;
            --text-main: #15291b;
            --text-muted: #4f5b51;
            --bg-soft: #eef6ed;
            --border: #d9e8dd;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text-main);
            background: radial-gradient(circle at top, #f3faf3 0%, #eef6ed 45%, #f8fbf9 100%);
        }
        .navbar { background: var(--primary); padding: 1rem 0; box-shadow: 0 10px 35px rgba(0,0,0,0.12); }
        .navbar-brand { color: white !important; font-size: 1.85rem; font-weight: 800; letter-spacing: -0.04em; }
        .nav-link { color: rgba(255,255,255,0.92) !important; font-weight: 600; }
        .nav-link:hover { color: #def6dd !important; }
        .dropdown-menu { min-width: 220px; border-radius: 1rem; border: 1px solid rgba(0,0,0,.08); }
        .user-menu-btn {
            color: #1f4f36;
            background: #fff;
            border-radius: 999px;
            padding: 0.45rem 1rem;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .page-header {
            margin-top: 2.5rem;
            padding: 2.5rem;
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(15,114,79,0.08);
        }
        .page-header h1 { margin: 0; font-size: 2.4rem; color: var(--text-main); }
        .page-header p { color: var(--text-muted); margin-top: .75rem; }
        .profile-panel, .orders-panel {
            background: white;
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(15,114,79,0.08);
            padding: 2rem;
            margin-top: 1.8rem;
        }
        .profile-top {
            display: flex;
            gap: 1.5rem;
            align-items: center;
            flex-wrap: wrap;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 26px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #2eb17e, #1d785a);
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
        }
        .profile-details strong { display: block; font-size: 1.1rem; margin-top: .3rem; }
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
            margin-top: 1.8rem;
        }
        .profile-card {
            background: var(--bg-soft);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 1.2rem 1.3rem;
        }
        .profile-card span { color: var(--text-muted); font-size: .95rem; }
        .profile-card strong { color: var(--text-main); margin-top: .5rem; display: block; }
        .orders-table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .orders-table th, .orders-table td { padding: 1rem; border-bottom: 1px solid #e8f0ea; text-align: left; }
        .orders-table th { background: #f3faf3; color: #1d5f44; font-weight: 700; }
        .orders-table tbody tr:hover { background: rgba(15,114,79,0.05); }
        .no-orders {
            padding: 1.4rem;
            border-radius: 20px;
            background: #f8fbf8;
            border: 1px solid #e5efe5;
            color: var(--text-muted);
            margin-top: 1rem;
        }
        .footer { background: var(--primary); color: white; text-align: center; padding: 1.25rem 0; margin-top: 3rem; font-size: .98rem; font-weight: 600; }
        @media (max-width: 991px) { .profile-grid { grid-template-columns: 1fr; } }
        @media (max-width: 767px) { .page-header, .profile-panel, .orders-panel { padding: 1.6rem; } }
    </style>
</head>
<body>


<div class="container">
    <div class="page-header">
        <h1>My Profile</h1>
        <p>All your account details and order history appear here. Use the top menu to navigate quickly.</p>
    </div>

    <div class="profile-panel">
        <div class="profile-top">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 1)); ?>
            </div>
            <div class="profile-details">
                <h2><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></h2>
                <p><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                <strong><?php echo htmlspecialchars($user['username'] ?? ''); ?></strong>
            </div>
        </div>

        <div class="profile-grid">
            <div class="profile-card">
                <span>Contact Number</span>
                <strong><?php echo htmlspecialchars($user['contact_no'] ?? 'Not available'); ?></strong>
            </div>
            <div class="profile-card">
                <span>Address</span>
                <strong><?php echo htmlspecialchars($user['addr'] ?? 'Not available'); ?></strong>
            </div>
            <div class="profile-card">
                <span>Gender</span>
                <strong><?php echo htmlspecialchars($user['gender'] ?? 'Not set'); ?></strong>
            </div>
            <div class="profile-card">
                <span>Registered Email</span>
                <strong><?php echo htmlspecialchars($user['email'] ?? ''); ?></strong>
            </div>
        </div>
    </div>
</div>
</body>
</html>
