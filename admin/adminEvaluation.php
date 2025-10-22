<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/header_admin.php'; 

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/loginForm.php');
    exit;
}

// Fetch evaluation requests from the database
$mysqli = "SELECT er.user_id, er.item_name, er.item_description, er.contact_method, er.image_path, er.created_at, u.username 
           FROM EvaluationRequests er 
           JOIN SystemUsers u ON er.user_id = u.user_id";
$result = $conn->query($mysqli); // Execute query directly

if (!$result) {
    echo "Error executing query: " . $conn->error;
    exit;
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Evaluation Requests</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
    <div class="content-admin">
        <h2>Evaluation Requests</h2>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Item Name</th>
                        <th>Item Description</th>
                        <th>Contact Method</th>
                        <th>Image</th>
                        <th>Request Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td data-label="Username"><?= htmlspecialchars($row['username'], ENT_QUOTES) ?></td>
                            <td data-label="Item Name"><?= htmlspecialchars($row['item_name'], ENT_QUOTES) ?></td>
                            <td data-label="Description"><?= htmlspecialchars($row['item_description'], ENT_QUOTES) ?></td>
                            <td data-label="Contact"><?= htmlspecialchars($row['contact_method'], ENT_QUOTES) ?></td>
                            <td data-label="Image">
                                <?php if ($row['image_path']): ?>
                                    <a href="/Compsec/coursework/<?= htmlspecialchars($row['image_path'], ENT_QUOTES) ?>" target="_blank">View Image</a>
                                <?php else: ?>
                                    No image
                                <?php endif; ?>
                            </td>
                            <td data-label="Date"><?= htmlspecialchars($row['created_at'], ENT_QUOTES) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-requests">No evaluation requests found.</p>
        <?php endif; ?>
    </div>
</body>
</html>