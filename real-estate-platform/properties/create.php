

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
// properties/create.php
// Handles the creation of a new property listing.

// Include database connection and header
require_once '../db.php';
require_once '../templates/header.php';

// --- Form Submission Logic ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $title = filter_var(trim($_POST['title']), FILTER_SANITIZE_STRING);
    $description = filter_var(trim($_POST['description']), FILTER_SANITIZE_STRING);
    $location = filter_var(trim($_POST['location']), FILTER_SANITIZE_STRING);
    $price = filter_var(trim($_POST['price']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $house_type = filter_var(trim($_POST['house_type']), FILTER_SANITIZE_STRING);

    // Basic validation
    if (empty($title) || empty($description) || empty($location) || empty($price) || empty($house_type)) {
        echo "<div class='alert alert-danger'>Please fill in all required fields.</div>";
    } else {
        try {
            // Prepare an insert statement
            $sql = "INSERT INTO properties (title, description, location, price, house_type) VALUES (:title, :description, :location, :price, :house_type)";
            $stmt = $pdo->prepare($sql);

            // Bind parameters
            $stmt->bindParam(':title', $title, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':location', $location, PDO::PARAM_STR);
            $stmt->bindParam(':price', $price, PDO::PARAM_STR);
            $stmt->bindParam(':house_type', $house_type, PDO::PARAM_STR);

            // Execute the statement
            if ($stmt->execute()) {
                // Get the ID of the new property
                $property_id = $pdo->lastInsertId();

                // --- Handle Image Uploads ---
                if (isset($_FILES['images'])) {
                    $upload_dir = '../uploads/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }

                    foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                        $file_name = basename($_FILES['images']['name'][$key]);
                        $target_file = $upload_dir . $file_name;

                        // Check if file is a valid image
                        $check = getimagesize($tmp_name);
                        if ($check !== false) {
                            if (move_uploaded_file($tmp_name, $target_file)) {
                                // Insert image path into database
                                $img_sql = "INSERT INTO images (property_id, image_path) VALUES (:property_id, :image_path)";
                                $img_stmt = $pdo->prepare($img_sql);
                                $img_stmt->bindParam(':property_id', $property_id, PDO::PARAM_INT);
                                $img_stmt->bindParam(':image_path', $target_file, PDO::PARAM_STR);
                                $img_stmt->execute();
                            }
                        }
                    }
                }
                echo "<div class='alert alert-success'>Property created successfully. <a href='list.php'>View all properties</a></div>";
            } else {
                echo "<div class='alert alert-danger'>Something went wrong. Please try again later.</div>";
            }
        } catch (PDOException $e) {
            die("ERROR: Could not execute $sql. " . $e->getMessage());
        }
    }
}
?>

<h2>Create New Property Listing</h2>
<form action="create.php" method="post" enctype="multipart/form-data">
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title" required>
    </div>
    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description" required></textarea>
    </div>
    <div>
        <label for="location">Location</label>
        <input type="text" name="location" id="location" required>
    </div>
    <div>
        <label for="price">Price</label>
        <input type="number" name="price" id="price" step="0.01" required>
    </div>
    <div>
        <label for="house_type">House Type</label>
        <select name="house_type" id="house_type" required>
            <option value="Apartment">Apartment</option>
            <option value="Villa">Villa</option>
            <option value="Townhouse">Townhouse</option>
            <option value="Penthouse">Penthouse</option>
            <option value="Bungalow">Bungalow</option>
        </select>
    </div>
    <div>
        <label for="images">Property Images</label>
        <input type="file" name="images[]" id="images" multiple accept="image/*">
    </div>
    <button type="submit">Create Property</button>
</form>

<?php
// Include the footer template
require_once '../templates/footer.php';
?>