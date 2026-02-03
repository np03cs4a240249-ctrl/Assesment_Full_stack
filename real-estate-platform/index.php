<?php
// index.php
require_once 'db.php'; // Ensure database connection is available
require_once 'templates/header.php';

/**
 * ELITE FETCH: Get the 3 most recent properties for the "Featured" section
 */
try {
    $stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 3");
    $featured_properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Landing Page Fetch Error: " . $e->getMessage());
    $featured_properties = [];
}
?>

<div class="hero-section">
    <h1>Find Your Dream Property</h1>
    <p>The best place to find apartments, villas, and townhouses.</p>
    <a href="properties/list.php" class="btn-primary">View All Listings</a>
</div>

<div class="container mt-4">
    <h2 class="section-title">Latest Featured Properties</h2>
    
    <div class="property-grid">
        <?php if (!empty($featured_properties)): ?>
            <?php foreach ($featured_properties as $prop): ?>
                <div class="property-card">
                    <div class="property-badge"><?= htmlspecialchars($prop['house_type']) ?></div>
                    <div class="property-info">
                        <h3><?= htmlspecialchars($prop['title']) ?></h3>
                        <p class="location"><i class="icon-loc"></i> <?= htmlspecialchars($prop['location']) ?></p>
                        <p class="price">$<?= number_format($prop['price'], 2) ?></p>
                        <a href="properties/detail.php?id=<?= $prop['id'] ?>" class="btn-outline">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No listings found. Start by <a href="properties/create.php">adding your first property</a>.</p>
        <?php endif; ?>
    </div>
</div>

<div class="features-section">
    <div class="feature-grid">
        <a href="properties/add_property.php" class="feature-card">
            <div class="feature-icon">➕</div>
            <div class="feature-info">
                <h3>Add Property</h3>
                <p>Create listings with titles, prices, and house types.</p>
            </div>
        </a>

        <a href="properties/list.php" class="feature-card">
            <div class="feature-icon">🔍</div>
            <div class="feature-info">
                <h3>Live Search</h3>
                <p>Filter houses by location and type in real-time.</p>
            </div>
        </a>

        
    </div>
</div>

<style>
/* CSS Variables for Clean Theming */
:root {
    --card-shadow: 0 4px 12px rgba(0,0,0,0.1);
}



.section-title { text-align: center; margin: 3rem 0 1.5rem; color: var(--primary-color); }

/* GRID SYSTEM */
.property-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.property-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: transform 0.3s ease;
    border: 1px solid #eee;
    position: relative;
}

.property-card:hover { transform: translateY(-5px); }

.property-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--secondary-color);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: bold;
}

.property-info { padding: 1.5rem; }
.property-info h3 { margin-top: 0; font-size: 1.25rem; }
.price { font-size: 1.5rem; font-weight: bold; color: #27ae60; margin: 10px 0; }

.btn-outline {
    display: block;
    text-align: center;
    padding: 0.8rem;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}


.features-section {
    padding: 40px 0;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.feature-card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #eee;
    text-decoration: none; /* Removes underline from links */
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    border-color: #00d4ff;
}

.feature-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
}

.feature-info h3 {
    margin: 0 0 10px 0;
    color: #0a2540;
    font-size: 1.25rem;
}

.feature-info p {
    margin: 0;
    color: #666;
    font-size: 0.95rem;
    line-height: 1.5;
}


@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@700&display=swap');

:root {
    /* Colors */
    --color-primary: #0a2540;
    --color-secondary: #00d4ff;
    --color-accent: #ffb700;
    --color-bg: #f8f9fa;
    --color-surface: #ffffff;
    --color-text: #333;
    --color-text-muted: #6c757d;
    --color-border: #dee2e6;
    --color-danger: #dc3545;

    /* Fonts */
    --font-primary: 'Poppins', sans-serif;
    --font-headings: 'Montserrat', sans-serif;

    /* Spacing */
    --spacing-xs: 0.5rem;
    --spacing-sm: 1rem;
    --spacing-md: 1.5rem;
    --spacing-lg: 2rem;
    --spacing-xl: 3rem;

    /* UI */
    --border-radius: 8px;
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
    --shadow-md: 0 5px 15px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 25px rgba(0,0,0,0.15);
    --transition-fast: all 0.25s ease;
}

/* ---------- Dark Mode ---------- */
body.dark-mode {
    --color-primary: #1a3a5e;
    --color-bg: #121212;
    --color-surface: #1e1e1e;
    --color-text: #e0e0e0;
    --color-text-muted: #a0a0a0;
    --color-border: #444;
}

/* ---------- 2. Global Reset ---------- */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: var(--font-primary);
    background: var(--color-bg);
    color: var(--color-text);
    line-height: 1.7;
}

img {
    max-width: 100%;
    display: block;
}

/* ---------- 3. Header & Navigation ---------- */
header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--color-surface);
    box-shadow: var(--shadow-md);
}

.main-header {
    border-bottom: 1px solid var(--color-border);
}

.navbar {
    margin: 0 auto;
    padding: var(--spacing-sm) var(--spacing-lg);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-logo {
    font-family: var(--font-headings);
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--color-primary);
}

.nav-menu {
    list-style: none;
    display: flex;
    gap: var(--spacing-lg);
    margin: 0;
    padding: 0;
}

.nav-link {
    color: var(--color-text);
    font-weight: 600;
    position: relative;
}

.nav-link::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 2px;
    background: var(--color-secondary);
    transition: width 0.3s;
}

.nav-link:hover::after {
    width: 100%;
}

/* ---------- Secondary Navbar ---------- */
.nav-2 {
    background: var(--color-primary);
}

.nav-2 .flex {
    margin: 0 auto;
    display: flex;
}

.nav-2 ul {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
}

.nav-2 li {
    position: relative;
}

.nav-2 a {
    color: #fff;
    padding: var(--spacing-sm) var(--spacing-md);
    display: block;
    font-weight: 600;
}

.nav-2 li:hover > a {
    background: rgba(255,255,255,0.1);
}

/* Dropdown */
.nav-2 li ul {
    position: absolute;
    top: 100%;
    left: 0;
    background: var(--color-surface);
    min-width: 200px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: var(--transition-fast);
    box-shadow: var(--shadow-lg);
}

.nav-2 li:hover ul {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.nav-2 li ul a {
    color: var(--color-text);
}

/* ---------- 4. Hero Section ---------- */
.hero-section {
    min-height: calc(100vh - 140px);
    padding: 6rem 2rem;
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url("https://www.hdwallpapers.net/previews/fc-barcelona-415.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    color: #fff;
    border-radius: 12px;
    margin: var(--spacing-lg);
}

.hero-section h1 {
    font-size: 3.5rem;
    margin: 0;
}

.hero-section p {
    font-size: 1.25rem;
    opacity: 0.9;
    margin-top: var(--spacing-sm);
}

.btn-primary {
    background: var(--color-accent);
    color: var(--color-primary);
    padding: 1rem 2.5rem;
    border-radius: 50px;
    font-weight: 700;
    margin-top: var(--spacing-md);
    display: inline-block;
}
</style>

<?php require_once 'templates/footer.php'; ?>