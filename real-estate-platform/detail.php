<?php
// detail.php - View a single property
require_once 'db.php';
require_once 'templates/header.php';

// 1. Get the ID from the URL (e.g., detail.php?id=5)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo "<div class='alert danger'>Invalid Property ID. <a href='index.php'>Go Back</a></div>";
    require_once 'templates/footer.php';
    exit;
}

// 2. Fetch property details from the database
try {
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$property) {
        echo "<div class='alert warning'>Property not found.</div>";
        require_once 'templates/footer.php';
        exit;
    }
} catch (PDOException $e) {
    die("Error fetching property: " . $e->getMessage());
}
?>

<style>
    .detail-wrapper {
        max-width: 800px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .detail-img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    .detail-info h1 { color: #0a2540; margin: 0; }
    .price-tag { color: #27ae60; font-size: 2rem; font-weight: bold; margin: 10px 0; }
    .loc-tag { color: #666; font-style: italic; }
    .desc-section { 
        border-top: 1px solid #eee; 
        margin-top: 20px; 
        padding-top: 20px; 
        line-height: 1.6;
    }
    .btn-back {
        display: inline-block;
        margin-bottom: 15px;
        text-decoration: none;
        color: #00d4ff;
        font-weight: bold;
    }
</style>

<div class="detail-wrapper">
    <a href="index.php" class="btn-back">← Back to All Properties</a>

    <?php if (!empty($property['image'])): ?>
        <img src="uploads/<?= htmlspecialchars($property['image']) ?>" class="detail-img" alt="Property">
    <?php else: ?>
        <img src="https://placehold.co/800x400?text=No+Photo" class="detail-img" alt="No Image">
    <?php endif; ?>

    <div class="detail-info">
        <h1><?= htmlspecialchars($property['title']) ?></h1>
        <p class="loc-tag">📍 <?= htmlspecialchars($property['location']) ?> | 🏠 <?= htmlspecialchars($property['house_type']) ?></p>
        <p class="price-tag">$<?= number_format($property['price'], 2) ?></p>

        <div class="desc-section">
            <h3>Description</h3>
            <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>