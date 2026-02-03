<?php
// properties/get_properties.php
require_once '../db.php';

// Start session to check user role
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to check if the current user is an admin
function isAdmin() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && $_SESSION["role"] === 'admin';
}

// --- Build SQL Query with Filters ---
$params = [];
$sql = "SELECT * FROM properties WHERE 1=1";

if (!empty($_GET['location'])) {
    $sql .= " AND location LIKE :location";
    $params[':location'] = '%' . $_GET['location'] . '%';
}
if (!empty($_GET['house_type'])) {
    $sql .= " AND house_type = :house_type";
    $params[':house_type'] = $_GET['house_type'];
}
if (!empty($_GET['min_price'])) {
    $sql .= " AND price >= :min_price";
    $params[':min_price'] = $_GET['min_price'];
}
if (!empty($_GET['max_price'])) {
    $sql .= " AND price <= :max_price";
    $params[':max_price'] = $_GET['max_price'];
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($properties) {
    foreach ($properties as $property) {
        // IMAGE LOGIC FIX:
        // We look for the image filename in the 'image' column of the properties table.
        // We use ../uploads/ because this file is inside the 'properties' folder.
        $imageName = !empty($property['image']) ? $property['image'] : '';
        $thumbnail = !empty($imageName) ? "../uploads/" . htmlspecialchars($imageName) : 'https://via.placeholder.com/300x200.png?text=No+Image';

        echo "<div class='property-card' style='border:1px solid #ddd; border-radius:8px; margin-bottom:20px; overflow:hidden;'>";
            
            // The <img> tag now points correctly to the uploads folder
            echo "<img src='" . $thumbnail . "' alt='" . htmlspecialchars($property['title']) . "' style='width:100%; height:200px; object-fit:cover;'>";
            
            echo "<div class='property-card-content' style='padding:15px;'>";
                echo "<h3>" . htmlspecialchars($property['title']) . "</h3>";
                echo "<p><strong>Location:</strong> " . htmlspecialchars($property['location']) . "</p>";
                echo "<p><strong>Type:</strong> " . htmlspecialchars($property['house_type']) . "</p>";
                echo "<p><strong>Price:</strong> $" . number_format($property['price'], 2) . "</p>";
            echo "</div>";

            // --- Role-Based Action Buttons ---
            // These only show if the user's role is 'admin' in the database
            if (isAdmin()) {
                echo "<div class='actions' style='padding: 10px; background: #f9f9f9; display: flex; gap: 10px; border-top: 1px solid #eee;'>";
                    echo "<a href='./properties/update.php?id=" . $property['id'] . "' class='edit-btn' style='color:#007bff; text-decoration:none; font-weight:bold;'>Edit</a>";
                    echo "<a href='./properties/delete.php?id=" . $property['id'] . "' class='delete-btn' style='color:#dc3545; text-decoration:none; font-weight:bold;' onclick='return confirm(\"Are you sure you want to delete this listing?\");'>Delete</a>";
                echo "</div>";
            }
            
            // Link to the detail page
            echo "<div style='padding: 10px;'>";
                echo "<a href='../detail.php?id=" . $property['id'] . "' style='display:block; text-align:center; background:#0a2540; color:white; padding:8px; border-radius:4px; text-decoration:none;'>View Full Details</a>";
            echo "</div>";

        echo "</div>";
    }
} else {
    echo "<p>No properties found matching your criteria.</p>";
}
?>