<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM Projects WHERE CreatedBy = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Projects</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Your Projects</h1>
        <a href="create_project.php" class="btn btn-success">Create New Project</a>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>Project ID</th>
                    <th>Project Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['ProjectID'] ?></td>
                        <td><?= $row['ProjectName'] ?></td>
                        <td><?= $row['Description'] ?></td>
                        <td>
                            <a href="create_task.php?project_id=<?= $row['ProjectID'] ?>" class="btn btn-primary">Add Task</a>
                            <a href="delete_project.php?id=<?= $row['ProjectID'] ?>" class="btn btn-danger">Delete</a>
                            <a href="view_tasks.php?project_id=<?= $row['ProjectID'] ?>" class="btn btn-info">View Tasks</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </div>
</body>
</html>
