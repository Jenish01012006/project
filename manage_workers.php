<?php
require_once '../includes/config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all workers
$workers = $pdo->query("SELECT w.*, a.name as area_name FROM workers w LEFT JOIN areas a ON w.area_id = a.id")->fetchAll();
$areas = $pdo->query("SELECT * FROM areas")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $area_id = $_POST['area_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO workers (name, email, password, area_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, $area_id]);
        header("Location: manage_workers.php");
        exit();
    }
    catch (PDOException $e) {
        $error = "Email already exists!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Workers | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/index.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #2c3e50; color: white; padding: 30px 0; position: fixed; height: 100%; }
        .main-content { margin-left: 260px; flex-grow: 1; padding: 30px; background: #f4f7f6; }
        .form-card { background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; }
        .data-table { width: 100%; mt: 20px; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
        .data-table th, .data-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <div class="sidebar">
            <h2 style="text-align: center; margin-bottom: 40px;">Surat Smart Admin</h2>
            <ul class="sidebar-links" style="list-style: none; padding: 0;">
                <li style="padding: 15px 30px;"><a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li style="padding: 15px 30px;"><a href="manage_complaints.php" style="color: white; text-decoration: none;"><i class="fas fa-list-alt"></i> Manage Complaints</a></li>
                <li style="padding: 15px 30px; background: rgba(255,255,255,0.05); border-left: 5px solid #00b09b;"><a href="#" style="color: white; text-decoration: none;"><i class="fas fa-users-cog"></i> Manage Workers</a></li>
                <li style="padding: 15px 30px; margin-top: 40px;"><a href="logout.php" style="color: white; text-decoration: none;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h2>Worker Management</h2>

            <div class="form-card">
                <h3><i class="fas fa-plus-circle"></i> Add New Worker</h3>
                <form action="" method="POST" style="display: grid; grid-template-columns: repeat(2, 1fr) 1fr 100px; gap: 15px; margin-top: 15px;">
                    <input type="text" name="name" placeholder="Name" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                    <input type="email" name="email" placeholder="Email" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                    <input type="password" name="password" placeholder="Password" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                    <select name="area_id" required style="padding: 10px; border-radius: 6px; border: 1px solid #ddd;">
                        <?php foreach ($areas as $a): ?>
                            <option value="<?php echo $a['id']; ?>"><?php echo $a['name']; ?></option>
                        <?php
endforeach; ?>
                    </select>
                    <button type="submit" style="padding: 10px; background: #00b09b; color: white; border: none; border-radius: 6px; cursor: pointer;">Add</button>
                </form>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Primary Area</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($workers as $w): ?>
                        <tr>
                            <td><?php echo $w['id']; ?></td>
                            <td><?php echo htmlspecialchars($w['name']); ?></td>
                            <td><?php echo htmlspecialchars($w['email']); ?></td>
                            <td><?php echo htmlspecialchars($w['area_name']); ?></td>
                            <td><span style="color: <?php echo $w['status'] == 'active' ? '#27ae60' : '#e74c3c'; ?>; font-weight: 700;"><?php echo strtoupper($w['status']); ?></span></td>
                        </tr>
                    <?php
endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../assets/js/theme-toggle.js"></script>
</body>
</html>
