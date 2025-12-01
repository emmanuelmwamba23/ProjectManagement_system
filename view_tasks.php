<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$project_id = $_GET['project_id'] ?? null;

if (!$project_id) {
    header("Location: projects.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Tasks WHERE ProjectID = ?");
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Tasks</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Tasks for Project ID: <?= $project_id ?></h1>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Task Name</th>
                    <th>Description</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['TaskID'] ?></td>
                        <td><?= $row['TaskName'] ?></td>
                        <td><?= $row['Description'] ?></td>
                        <td><?= $row['Status'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="projects.php" class="btn btn-info mt-3">Back to Projects</a>
    </div>
</body>
</html>
