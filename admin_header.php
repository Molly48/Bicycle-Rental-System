<?php
// admin/admin_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Protect all admin pages (except login)
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$currentPage = $currentPage ?? ''; // set from each page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Pedal Malaysia</title>
    <style>
        :root {
            --brand-orange: #ff7a00;
            --brand-orange-dark: #e86500;
            --brand-beige: #ffe6b8;
            --bg-light: #f7f5f0;
            --card-radius: 18px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg-light);
            color: #333;
        }

        .admin-wrapper {
            display: grid;
            grid-template-columns: 240px 1fr;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            background: #fff3dd;
            border-right: 1px solid #f3d19b;
            padding: 20px 18px;
        }
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
        }
        .logo-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--brand-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
        }
        .sidebar-logo span {
            font-weight: bold;
            font-size: 16px;
            color: #ff6700;
        }
        .sidebar-nav { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li { margin-bottom: 8px; }
        .sidebar-nav a {
            display: block;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #444;
            font-size: 14px;
        }
        .sidebar-nav a.active,
        .sidebar-nav a:hover {
            background: var(--brand-orange);
            color: #fff;
        }

        /* MAIN */
        .admin-main { display: flex; flex-direction: column; }

        .topbar {
            background: linear-gradient(90deg, var(--brand-orange), #ff9a2b);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
        }
        .topbar-title { font-size: 20px; font-weight: bold; }
        .topbar-subtitle { font-size: 13px; opacity: 0.9; }
        .topbar-user { font-size: 14px; }
        .topbar-user a { color: #fff; text-decoration: underline; margin-left: 10px; }

        .content { padding: 22px 24px 32px; }
        .content h2 { margin-top: 0; margin-bottom: 15px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: #fff;
            border-radius: var(--card-radius);
            padding: 16px 18px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.06);
        }
        .stat-label { font-size: 13px; color: #777; margin-bottom: 6px; }
        .stat-value { font-size: 24px; font-weight: bold; color: #333; }
        .stat-tag {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 8px;
            font-size: 11px;
            border-radius: 20px;
            background: var(--brand-beige);
            color: #8a4b00;
        }

        .card {
            background: #fff;
            border-radius: var(--card-radius);
            box-shadow: 0 3px 8px rgba(0,0,0,0.06);
            padding: 16px 18px 22px;
            margin-bottom: 20px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 10px;
        }
        .card-header h3 { margin: 0; font-size: 17px; }
        .card-header span { font-size: 12px; color: #777; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        thead { background: #ffe2b3; }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #f1e1c7;
            text-align: left;
        }
        tbody tr:hover { background: #fff9f0; }

        .status-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .status-pending  { background: #fff3cd; color: #856404; }
        .status-complete { background: #d4edda; color: #155724; }
        .status-late     { background: #f8d7da; color: #721c24; }

        .btn-small {
            padding: 5px 10px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-primary { background: var(--brand-orange); color: #fff; }
        .btn-primary:hover { background: var(--brand-orange-dark); }
        .btn-danger { background: #dc3545; color:#fff; }
        .btn-outline {
            background:#fff;
            border:1px solid #ddd;
        }

        .badge {
            display:inline-block;
            padding:3px 8px;
            border-radius:999px;
            background:#eee;
            font-size:11px;
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-circle">🚲</div>
            <span>Pedal Malaysia</span>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="bookings.php" class="<?= $currentPage === 'bookings' ? 'active' : '' ?>">Bookings</a></li>
            <li><a href="bikes.php" class="<?= $currentPage === 'bikes' ? 'active' : '' ?>">Bikes</a></li>
            <li><a href="customers.php" class="<?= $currentPage === 'customers' ? 'active' : '' ?>">Customers</a></li>
            <li><a href="ratings.php" class="<?= $currentPage === 'ratings' ? 'active' : '' ?>">Ratings</a></li>
            <li><a href="contacts.php" class="<?= $currentPage === 'contacts' ? 'active' : '' ?>">Contact Messages</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="admin-main">
        <header class="topbar">
            <div>
                <div class="topbar-title">Admin Panel</div>
                <div class="topbar-subtitle">Manage Pedal Malaysia system</div>
            </div>
            <div class="topbar-user">
                Logged in as <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>
                <a href="../index.php">View site</a>
                <a href="logout.php">Logout</a>
            </div>
        </header>

        <div class="content">
