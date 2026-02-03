<?php
// templates/header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function is_admin() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && $_SESSION["role"] === 'admin';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real Estate Platform</title>
    <base href="/~np03cs4a240249/real-estate-platform/">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

<header class="main-header">
    <nav class="navbar">
        <a href="./index.php" class="nav-logo">RealEstate</a>
        <ul class="nav-menu">

            <li class="nav-item">
                <a href="./index.php" class="nav-link">Home</a>
            </li>
            <li class="nav-item">
                <a href="./properties/list.php" class="nav-link">Properties</a>
            </li>

            <?php if (is_admin()): // If user is an admin, link to admin dashboard ?>
            <li class="nav-item">
                <a href="./admin/login.php" class="nav-link admin-link">Admin Dashboard</a>
            </li>
            <?php endif; ?>

            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <li class="nav-item">
                    <a href="./properties/logout.php" class="nav-link">Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="./properties/login.php" class="nav-link">Login</a>
                </li>
                <li class="nav-item">
                    <a href="./properties/register.php" class="nav-link">Register</a>
                </li>
                <li class="nav-item">
                <span class="dark-mode-toggle" id="darkModeToggle">🌙</span>
                </li>

            <?php endif; ?>
        </ul>
    </nav>

    <div class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>

         <div class="menu">
            <ul>
               <li><a href="#">my listings<i class="fas fa-angle-down"></i></a>
                  <ul>
                     
                     <li><a href="./properties/add_property.php">post property</a></li>
                     <li><a href="./properties/list.php">my listings</a></li>
                  </ul>
               </li>
               <li><a href="#">options<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="./properties/list.php">filter search</a></li>
                     <li><a href="./properties/list.php">all listings</a></li>
                  </ul>
               </li>
               <li><a href="#">help<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="">about us</a></i></li>
                     <li><a href="">contact us</a></i></li>
                     
                  </ul>
               </li>
            </ul>
         </div>

         
      </section>
            </div>

</header>

<main class="container">

