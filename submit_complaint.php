<?php
require_once '../includes/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $area_id = $_POST['area_id'];
    $description = $_POST['description'];
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    // Handle image upload
    $target_dir = "../uploads/complaints/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_name = time() . "_" . basename($_FILES["waste_image"]["name"]);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["waste_image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["waste_image"]["tmp_name"], $target_file)) {
            // Image uploaded successfully, now insert into database
            try {
                $pdo->beginTransaction();

                // Generate Unique Complaint ID: COMP-YYYY-XXXX
                $year = date('Y');
                $random = strtoupper(bin2hex(random_bytes(2))); // 4 random chars
                $unique_id = "COMP-$year-$random";

                $stmt = $pdo->prepare("INSERT INTO complaints (complaint_id, user_id, area_id, image_path, location_lat, location_lng, description, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$unique_id, $user_id, $area_id, $image_name, $lat, $lng, $description]);

                $complaint_db_id = $pdo->lastInsertId();

                // Log the initial status
                $log_stmt = $pdo->prepare("INSERT INTO complaint_status_logs (complaint_id, status, updated_by_type, updated_by_id, comment) VALUES (?, 'pending', 'user', ?, 'Complaint raised by user')");
                $log_stmt->execute([$complaint_db_id, $user_id]);

                $pdo->commit();
                $_SESSION['success'] = "Complaint raised successfully! You can track its status in the history section.";
                header("Location: history.php");
                exit();
            }
            catch (PDOException $e) {
                $pdo->rollBack();
                $_SESSION['error'] = "Error saving complaint: " . $e->getMessage();
            }
        }
        else {
            $_SESSION['error'] = "Sorry, there was an error uploading your file.";
        }
    }
    else {
        $_SESSION['error'] = "File is not an image.";
    }

    header("Location: raise_complaint.php");
    exit();
}
?>
