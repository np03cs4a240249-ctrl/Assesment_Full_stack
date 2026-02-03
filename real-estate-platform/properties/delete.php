

<?php
// File: properties/create.php (or update.php, or delete.php)

// Start session and check for admin role
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// If user is not logged in or is not an admin, redirect to homepage
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    header("location: /real-estate-platform/index.php");
    exit;
}

// --- Rest of the file's code follows ---
require_once '../db.php';
// ...
?>


<?php
// properties/delete.php
// Handles the deletion of a property.

require_once '../db.php';

// Check if ID is set and not empty
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

    try {
        // Before deleting the property, delete associated images from the server
        $img_sql = "SELECT image_path FROM images WHERE property_id = :id";
        $img_stmt = $pdo->prepare($img_sql);
        $img_stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $img_stmt->execute();
        $images = $img_stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($images as $image) {
            if (file_exists($image['image_path'])) {
                unlink($image['image_path']); // Delete the file from the server
            }
        }

        // Prepare a delete statement for the property
        // The foreign key constraint with ON DELETE CASCADE will automatically delete image records
        $sql = "DELETE FROM properties WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the statement
        if ($stmt->execute()) {
            // Redirect back to the property list
            header("Location: list.php");
            exit();
        } else {
            echo "Error deleting record.";
        }
    } catch (PDOException $e) {
        die("ERROR: Could not execute delete. " . $e->getMessage());
    }
} else {
    // If no ID is provided, redirect to the list
    header("Location: list.php");
    exit();
}
?>