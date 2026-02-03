
<?php
// properties/list.php
// Displays all property listings and provides live filtering.

// Include database connection and header
require_once '../db.php';
require_once '../templates/header.php';


// Fetch all distinct locations and house types for filter dropdowns
$locations = $pdo->query("SELECT DISTINCT location FROM properties ORDER BY location ASC")->fetchAll(PDO::FETCH_COLUMN);
$house_types = $pdo->query("SELECT DISTINCT house_type FROM properties ORDER BY house_type ASC")->fetchAll(PDO::FETCH_COLUMN);
?>
<link rel="stylesheet" href="../css/style.css">
<h2>Property Listings</h2>

<!-- Filter Form -->
<form id="filter-form">
    <input type="text" id="location" name="location" placeholder="Filter by Location...">
    
    <select id="house_type" name="house_type">
        <option value="">All House Types</option>
        <?php foreach ($house_types as $type): ?>
            <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
        <?php endforeach; ?>
    </select>

    <input type="number" id="min_price" name="min_price" placeholder="Min Price">
    <input type="number" id="max_price" name="max_price" placeholder="Max Price">
</form>

<!-- Container for property listings, to be updated by Ajax -->
<div id="property-listings">
    <!-- Initial property listings will be loaded here by Ajax -->
</div>

<script>
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    const propertyListings = document.getElementById('property-listings');

    // --- Function to Fetch and Display Properties ---
    function fetchProperties() {
        // Create a FormData object from the form
        const formData = new FormData(filterForm);
        
        // Construct query parameters
        const params = new URLSearchParams(formData).toString();

        // Use fetch API to get properties from the backend
        fetch('get_properties.php?' + params)
            .then(response => response.text()) // Get response as text
            .then(data => {
                // Update the property listings container with the new data
                propertyListings.innerHTML = data;
            })
            .catch(error => {
                console.error('Error fetching properties:', error);
                propertyListings.innerHTML = '<p>Error loading properties. Please try again.</p>';
            });
    }

    // --- Event Listeners for Live Filtering ---
    // Trigger fetch on any input change in the form
    filterForm.addEventListener('input', function(e) {
        fetchProperties();
    });

    // Initial load of all properties
    fetchProperties();
});
</script>
<script src="js/main.js"></script>
<?php
// Include the footer template
require_once '../templates/footer.php';
?>