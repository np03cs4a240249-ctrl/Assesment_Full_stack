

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
// properties/update.php
// Handles editing and updating an existing property.

require_once '../db.php';
require_once '../templates/header.php';

// Check if an ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = filter_var($_GET['id'], FILTER_SANITIZE_NUMBER_INT);

// --- Handle Form Submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $title = filter_var(trim($_POST['title']), FILTER_SANITIZE_STRING);
    $description = filter_var(trim($_POST['description']), FILTER_SANITIZE_STRING);
    $location = filter_var(trim($_POST['location']), FILTER_SANITIZE_STRING);
    $price = filter_var(trim($_POST['price']), FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $house_type = filter_var(trim($_POST['house_type']), FILTER_SANITIZE_STRING);

    try {
        // Prepare an update statement
        $sql = "UPDATE properties SET title = :title, description = :description, location = :location, price = :price, house_type = :house_type WHERE id = :id";
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        $stmt->bindParam(':house_type', $house_type, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Property updated successfully. <a href='list.php'>Back to list</a></div>";
        } else {
            echo "<div class='alert alert-danger'>Failed to update property.</div>";
        }
    } catch (PDOException $e) {
        die("ERROR: Could not execute $sql. " . $e->getMessage());
    }
}

// --- Fetch Property Data for the Form ---
try {
    $sql = "SELECT * FROM properties WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $property = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        header("Location: list.php"); // Redirect if property not found
        exit;
    }
} catch (PDOException $e) {
    die("ERROR: Could not fetch property. " . $e->getMessage());
}
?>

<h2>Edit Property: <?php echo htmlspecialchars($property['title']); ?></h2>
<form action="update.php?id=<?php echo $id; ?>" method="post">
    <div>
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($property['title']); ?>" required>
    </div>
    <div>
        <label for="description">Description</label>
        <textarea name="description" id="description" required><?php echo htmlspecialchars($property['description']); ?></textarea>
    </div>
    <div>
        <label for="location">Location</label>
        <input type="text" name="location" id="location" value="<?php echo htmlspecialchars($property['location']); ?>" required>
    </div>
    <div>
        <label for="price">Price</label>
        <input type="number" name="price" id="price" value="<?php echo htmlspecialchars($property['price']); ?>" step="0.01" required>
    </div>
    <div>
        <label for="house_type">House Type</label>
        <select name="house_type" id="house_type" required>
            <option value="Apartment" <?php if($property['house_type'] == 'Apartment') echo 'selected'; ?>>Apartment</option>
            <option value="Villa" <?php if($property['house_type'] == 'Villa') echo 'selected'; ?>>Villa</option>
            <option value="Townhouse" <?php if($property['house_type'] == 'Townhouse') echo 'selected'; ?>>Townhouse</option>
            <option value="Penthouse" <?php if($property['house_type'] == 'Penthouse') echo 'selected'; ?>>Penthouse</option>
            <option value="Bungalow" <?php if($property['house_type'] == 'Bungalow') echo 'selected'; ?>>Bungalow</option>
        </select>
    </div>
    <button type="submit">Update Property</button>
</form>

<?php
require_once '../templates/footer.php';
?>