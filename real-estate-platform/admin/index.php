<?php
// admin/index.php
require_once 'admin_header.php';

// Your existing logic for counting properties and users
try {
    $total_properties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
    $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $e) {
    $total_properties = 0;
    $total_users = 0;
}
?>

<h1 style="color: #0a2540;">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
<p style="color: #666;">Here is an overview of your platform performance.</p>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3>🏠 Total Properties</h3>
        <p><?php echo $total_properties; ?></p>
    </div>
    <div class="stat-card">
        <h3>👥 Registered Users</h3>
        <p><?php echo $total_users; ?></p>
    </div>
</div>

<hr style="border: 0; border-top: 1px solid #eee; margin: 40px 0;">

<div class="quick-actions">
    <h2>Management Tasks</h2>
    <div style="display: flex; gap: 15px; margin-top: 20px;">
        <a href="../properties/add_property.php" class="btn" style="background:#27ae60; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Add New Property</a>
        <a href="../properties/list.php" class="btn" style="background:#0a2540; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Manage Listings</a>
    </div>
</div>

<style>
/* Clean styles based on your structure */
.dashboard-stats { display: flex; gap: 2rem; margin-top: 30px; }
.stat-card { background: #fff; border: 1px solid #ddd; padding: 2rem; flex: 1; text-align: center; border-radius: 10px; transition: transform 0.2s; }
.stat-card:hover { transform: translateY(-5px); border-color: #00d4ff; }
.stat-card h3 { margin: 0; font-size: 1.1rem; color: #666; }
.stat-card p { font-size: 3rem; font-weight: 800; color: #0a2540; margin: 10px 0; }
</style>

<?php require_once 'admin_footer.php'; ?>