<?php
session_start();
require_once '../includes/db.php';

if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['error'] = "Invalid request.";
    header('Location: ../public/loginForm.php');
    exit;
}
unset($_SESSION['csrf_token']);

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../public/loginForm.php');
    exit; 
}

$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data and sanitize inputs
    $item_name = htmlspecialchars($_POST['itemName']);
    $item_description = htmlspecialchars($_POST['itemDescription']);
    $contact_method = $_POST['contact'];
    $image_path = null;  // Default to null if no image is uploaded

    // Validate file upload (size, type)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    $max_size = 5 * 1024 * 1024; // 5MB max size

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // Use finfo_file to determine the actual MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $_FILES['photo']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, $allowed_types)) {
            $_SESSION['error_message'] = "Only image files (JPG, PNG, GIF) are allowed.";
            header("Location: ../user/evaluation.php");
            exit;
        }

        if ($_FILES['photo']['size'] > $max_size) {
            $_SESSION['error_message'] = "File size exceeds the maximum limit of 5MB.";
            header("Location: ../user/evaluation.php");
            exit;
        }

        // check the file extension
        $file_extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) {
            $_SESSION['error_message'] = "Invalid file extension. Only JPG, PNG, and GIF are allowed";
            header("Location: ../user/evaluation.php");
            exit;
        }

        // Generate a unique filename to prevent overwriting
        $filename = uniqid() . '_' . basename($_FILES['photo']['name']);
        $uploads_dir = dirname(__DIR__) . '/uploads/';

        // Validate file path to prevent directory traversal attacks
        $destination_path = $uploads_dir . $filename;
        $relative_image_path = 'uploads/' . $filename;

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destination_path)) {
            // Set permissions (optional but recommended)
            chmod($destination_path, 0644);

            // Set the relative image path to store in the database
            $image_path = $relative_image_path;
        } else {
            $_SESSION['error_message'] = "Error uploading the file. Error code: " . $_FILES['photo']['error'];
            header("Location: ../user/evaluation.php");
            exit;
        }
    }

    // Insert the evaluation request into the database
    $mysqli = "INSERT INTO EvaluationRequests (user_id, item_name, item_description, contact_method, image_path, created_at)
                     VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($mysqli);
    if ($stmt) {
        $stmt->bind_param("issss", $user_id, $item_name, $item_description, $contact_method, $image_path);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Store success message in session to display later
            $_SESSION['success_message'] = "Evaluation request submitted successfully!";
        } else {
            // Store error message in session to display later
            $_SESSION['error_message'] = "Failed to submit the evaluation request.";
        }
        $stmt->close();
    } else {
        die("Failed to prepare statement: " . $conn->error);
    }
}

// Close the database connection
$conn->close();

// Redirect to the form or wherever needed
header("Location: ../user/profile.php");
exit;
?>
