<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/header.php'; 

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: ../public/loginForm.php');
    exit;
}

// Prepare SQL statement to fetch user details and all evaluation requests
$stmt = $conn->prepare(
    'SELECT s.forename, s.surname, s.email, e.item_name, e.item_description, e.image_path
     FROM SystemUsers s 
     LEFT JOIN EvaluationRequests e ON s.user_id = e.user_id
     WHERE s.user_id = ?'
);
$stmt->bind_param('i', $_SESSION['user_id']);  

// Execute and bind the result
$user_details = [];
$evaluations = [];
if ($stmt->execute()) {
    $result = $stmt->get_result();
    // Fetch the user details from the first row
    if ($row = $result->fetch_assoc()) {
        $user_details = [
            'forename' => $row['forename'],
            'surname' => $row['surname'],
            'email' => $row['email'],
        ];
        // Check if the evaluation fields are not NULL
        if ($row['item_name'] || $row['item_description'] || $row['image_path']) {
            $evaluations[] = [
                'item_name' => $row['item_name'],
                'item_description' => $row['item_description'],
                'image_path' => $row['image_path'],
            ];
        }
        // Fetch additional evaluation requests
        while ($row = $result->fetch_assoc()) {
            if ($row['item_name'] || $row['item_description'] || $row['image_path']) {
                $evaluations[] = [
                    'item_name' => $row['item_name'],
                    'item_description' => $row['item_description'],
                    'image_path' => $row['image_path'],
                ];
            }
        }
    }
} else {
    echo "Error executing query: " . $stmt->error;
    exit;
}

$stmt->close(); 
$conn->close(); 
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Profile Page</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
    <div class="profile-content">
        <div class="profile-box">
            <h2>Your Profile Details</h2>
            <p><strong>Forename:</strong> <?= htmlspecialchars($user_details['forename'] ?? 'N/A', ENT_QUOTES) ?></p>
            <p><strong>Surname:</strong> <?= htmlspecialchars($user_details['surname'] ?? 'N/A', ENT_QUOTES) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user_details['email'] ?? 'N/A', ENT_QUOTES) ?></p>

            <h3>Your Evaluation Requests</h3>
            <?php
            if (count($evaluations) > 0):
                foreach ($evaluations as $index => $evaluation):
                    $item_name = htmlspecialchars($evaluation['item_name'] ?? 'N/A', ENT_QUOTES);
                    $item_description = htmlspecialchars($evaluation['item_description'] ?? 'N/A', ENT_QUOTES);
                    $image_path = htmlspecialchars($evaluation['image_path'] ?? '', ENT_QUOTES);
                    ?>
                    <div class="evaluation-item">
                        <h4>Evaluation <?= $index + 1 ?>:</h4>
                        <p><strong>Item Name:</strong> <?= $item_name ?></p>
                        <p><strong>Item Description:</strong> <?= $item_description ?></p>
                        <p><strong>Image:</strong> 
                            <?php if ($image_path): ?>
                                <a href="/Compsec/coursework/<?= $image_path ?>" target="_blank">View Image</a>
                            <?php else: ?>
                                No image provided
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php
                endforeach;
            else:
                echo "<p>No evaluation requests found.</p>";
            endif;
            ?>
        </div>
    </div>
</body>
</html>