<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch areas for the dropdown
$areas = $pdo->query("SELECT * FROM areas")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raise Complaint | Surat Smart Waste</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--secondary-gradient); color: white; padding: 30px 0; position: fixed; height: 100%; }
        .sidebar-links { list-style: none; }
        .sidebar-links li { padding: 15px 30px; }
        .sidebar-links li.active { background: rgba(255,255,255,0.1); border-left: 4px solid #00b09b; }
        .sidebar-links a { color: white; text-decoration: none; display: flex; align-items: center; gap: 12px; font-weight: 500; }
        .main-content { margin-left: 250px; flex-grow: 1; padding: 40px; background: #f8f9fa; }
        .form-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 700px; margin: 0 auto; }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 600; color: var(--text-dark); }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; outline: none; }
        .btn-submit { background: var(--primary-gradient); color: white; padding: 12px 30px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; display: block; width: 100%; font-size: 1.1rem; }
        #location-status { margin-top: 10px; font-size: 0.85rem; color: #666; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2 style="text-align: center; margin-bottom: 40px;">Surat Smart Waste</h2>
            <ul class="sidebar-links">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="active"><a href="#"><i class="fas fa-plus-circle"></i> Raise Complaint</a></li>
                <li><a href="history.php"><i class="fas fa-history"></i> Complaint History</a></li>
                <li><a href="logout.php" style="margin-top: 20px;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="form-card">
                <h2 style="margin-bottom: 30px; color: var(--text-dark);"><i class="fas fa-bullhorn" style="color: #00b09b;"></i> Raise Garbage Complaint</h2>
                
                <form action="submit_complaint.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label><i class="fas fa-image"></i> Upload Waste Image</label>
                        <input type="file" name="waste_image" accept="image/*" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Select Area</label>
                        <select name="area_id" required>
                            <option value="">-- Choose your area --</option>
                            <?php foreach ($areas as $area): ?>
                                <option value="<?php echo $area['id']; ?>"><?php echo htmlspecialchars($area['name']); ?> (<?php echo $area['pincode']; ?>)</option>
                            <?php
endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-location-arrow"></i> Automatic Location Detection</label>
                        <button type="button" onclick="getLocation()" style="padding: 8px 15px; background: #f0f0f0; border: 1px solid #ddd; border-radius: 5px; cursor: pointer;">
                            <i class="fas fa-crosshairs"></i> Get Current Location
                        </button>
                        <p id="location-status">Detecting location automatically helps workers find the spot faster.</p>
                        <input type="hidden" name="lat" id="lat">
                        <input type="hidden" name="lng" id="lng">
                        <div id="map" style="width: 100%; height: 250px; border-radius: 10px; margin-top: 15px; background: #eee; display: flex; align-items: center; justify-content: center; border: 1px solid #ddd;">
                            <span style="color: #888;">Visual Location Picker (Requires Google Maps API Key)</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-pencil-alt"></i> Description / Landmarks</label>
                        <textarea name="description" rows="3" placeholder="Near XYZ store, opposite to ABC building..." required></textarea>
                    </div>

                    <button type="submit" class="btn-submit">Submit Complaint</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function getLocation() {
            const status = document.getElementById('location-status');
            if (!navigator.geolocation) {
                status.innerHTML = "Geolocation is not supported by your browser.";
                return;
            }

            status.innerHTML = "Detecting location...";
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                document.getElementById('lat').value = lat;
                document.getElementById('lng').value = lng;
                status.innerHTML = `<span style="color: #00b09b;"><i class="fas fa-check-circle"></i> Location detected: ${lat.toFixed(4)}, ${lng.toFixed(4)}</span>`;
            }, () => {
                status.innerHTML = `<span style="color: #e74c3c;"><i class="fas fa-exclamation-triangle"></i> Unable to retrieve location. Please select area manually.</span>`;
            });
        }
    </script>
    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
