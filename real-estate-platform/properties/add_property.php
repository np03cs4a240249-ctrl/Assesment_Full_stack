<?php
// properties/add_property.php
// Full implementation with Photo Upload and User Linking

// 1. DYNAMIC PATHING: Ensures db.php and headers are found from the subfolder
require_once dirname(__DIR__) . '/db.php';
require_once dirname(__DIR__) . '/templates/header.php';

// 2. SECURITY: Force login to access this page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php");
    exit;
}

$message = "";

// 3. FORM PROCESSING LOGIC
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize text inputs
    $title       = htmlspecialchars(trim($_POST['title']));
    $description = htmlspecialchars(trim($_POST['description']));
    $location    = htmlspecialchars(trim($_POST['location']));
    $price       = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);
    $house_type  = htmlspecialchars(trim($_POST['house_type']));
    $user_id     = $_SESSION["id"];

    // PHOTO HANDLING
    $upload_dir = dirname(__DIR__) . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // Automatically create the uploads folder
    }

    $photo      = $_FILES['property_photo'];
    $photo_name = $photo['name'];
    $tmp_name   = $photo['tmp_name'];
    $extension  = pathinfo($photo_name, PATHINFO_EXTENSION);
    
    // Create a unique filename using timestamp
    $new_photo_name = time() . '.' . $extension;
    $upload_path    = $upload_dir . $new_photo_name;

    if ($title && $price && $location && $house_type && !empty($photo_name)) {
        if (move_uploaded_file($tmp_name, $upload_path)) {
            try {
                // INSERT including user_id and image path
                $sql = "INSERT INTO properties (user_id, title, description, location, price, house_type, image) 
                        VALUES (:uid, :title, :descr, :loc, :price, :htype, :img)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'uid'   => $user_id,
                    'title' => $title,
                    'descr' => $description,
                    'loc'   => $location,
                    'price' => $price,
                    'htype' => $house_type,
                    'img'   => $new_photo_name
                ]);

                $message = "<div class='alert success'>✅ Property and Photo published successfully!</div>";
            } catch (PDOException $e) {
                $message = "<div class='alert danger'>❌ Database Error: " . $e->getMessage() . "</div>";
            }
        } else {
            $message = "<div class='alert danger'>❌ Failed to upload photo. Check folder permissions.</div>";
        }
    } else {
        $message = "<div class='alert warning'>⚠️ Please fill all fields and select a photo.</div>";
    }
}
?>

<style>
    .post-card {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border: 1px solid #eee;
    }
    .post-card h2 { text-align: center; color: #0a2540; margin-bottom: 25px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 12px; border: 1.5px solid #ddd; border-radius: 8px; font-size: 1rem;
    }
    .form-group input:focus { border-color: #00d4ff; outline: none; }
    .btn-submit {
        width: 100%; padding: 15px; background: #0a2540; color: white;
        border: none; border-radius: 8px; font-size: 1.1rem; font-weight: 700; cursor: pointer;
    }
    .btn-submit:hover { background: #00d4ff; color: #0a2540; }
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600; }
    .success { background: #d4edda; color: #155724; }
    .danger { background: #f8d7da; color: #721c24; }
</style>



<div class="post-card">
    <h2>Post New Property</h2>
    <?php echo $message; ?>

    <form action="add_property.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Property Photo (Required)</label>
            <input type="file" name="property_photo" accept="image/*" required>
        </div>

        <div class="form-group">
            <label>Property Title</label>
            <input type="text" name="title" placeholder="e.g. Modern Ocean-View Villa" required>
        </div>

        <div class="form-group">
            <label>House Type</label>
            <select name="house_type" required>
                <option value="Apartment">Apartment</option>
                <option value="Villa">Villa</option>
                <option value="House">House</option>
            </select>
        </div>

        <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" step="0.01" placeholder="500000.00" required>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" placeholder="City, Area" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Describe the features..."></textarea>
        </div>

        <button type="submit" class="btn-submit">Publish Listing</button>
    </form>
</div>

<?php 
require_once dirname(__DIR__) . '/templates/footer.php'; 
?>