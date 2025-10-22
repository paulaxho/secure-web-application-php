<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/header_admin.php'; 


// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/loginForm.php');
    exit;
}

// Fetch user details along with their evaluation request status using a prepared statement
$mysqli = "
    SELECT u.user_id, u.username, u.forename, u.surname, u.email, u.phone_number, u.role,
           CASE WHEN e.user_id IS NOT NULL THEN 'Yes' ELSE 'No' END AS has_evaluations
    FROM SystemUsers u
    LEFT JOIN EvaluationRequests e ON u.user_id = e.user_id
";
$stmt = $conn->prepare($mysqli);
$stmt->execute();
$result = $stmt->get_result();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Users</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
    <div class="content-admin">
        <h2>User Information</h2>
        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Forename</th>
                        <th>Surname</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Role</th>
                        <th>Has Evaluation Request</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td data-label="Username"><?= htmlspecialchars($row['username'], ENT_QUOTES) ?></td>
                            <td data-label="Forename"><?= htmlspecialchars($row['forename'], ENT_QUOTES) ?></td>
                            <td data-label="Surname"><?= htmlspecialchars($row['surname'], ENT_QUOTES) ?></td>
                            <td data-label="Email"><?= htmlspecialchars($row['email'], ENT_QUOTES) ?></td>
                            <td data-label="Phone Number"><?= htmlspecialchars($row['phone_number'], ENT_QUOTES) ?></td>
                            <td data-label="Role"><?= htmlspecialchars($row['role'], ENT_QUOTES) ?></td>
                            <td data-label="Has Evaluation Request"><?= htmlspecialchars($row['has_evaluations'], ENT_QUOTES) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-users">No users found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
