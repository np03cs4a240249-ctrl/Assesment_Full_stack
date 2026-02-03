<?php
// admin/admin_header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Security: Kick out non-admins
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== 'admin') {
    header("location: ../login.php");
    exit;
}

require_once '../db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .admin-header { background-color: #0a2540; color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .admin-nav { display: flex; justify-content: space-between; align-items: center; padding: 1rem 5%; }
        .admin-nav ul { list-style: none; display: flex; gap: 20px; margin: 0; }
        .admin-nav a { color: #fff; text-decoration: none; font-weight: 500; }
        .admin-nav a:hover { color: #00d4ff; }
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 30px; background: #fff; border-radius: 12px; shadow: 0 4px 6px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<header class="admin-header">
    <nav class="admin-nav">
        <div class="logo" style="font-size:1.5rem;">🏠 RealEstate <span style="color:#00d4ff">Admin</span></div>
        <ul>
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="../index.php" target="_blank">View Website</a></li>
            <li><a href="../logout.php" style="color:#ff4d4d;">Logout</a></li>
        </ul>
    </nav>
</header>

<main class="admin-container">