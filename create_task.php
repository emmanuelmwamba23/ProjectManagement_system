<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$project_id = $_GET['project_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_name = trim($_POST['task_name']);
    $description = trim($_POST['description']);

    // Input validation
    if (empty($task_name) || empty($description) || empty($project_id)) {
        echo "All fields are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Tasks (ProjectID, TaskName, Description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $project_id, $task_name, $description);
        if ($stmt->execute()) {
            echo "Task added successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Task</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Add New Task</h1>
        <form method="post">
            <input type="text" name="task_name" placeholder="Task Name" class="form-control" required>
            <textarea name="description" placeholder="Task Description" class="form-control" required></textarea>
            <button type="submit" class="btn btn-success mt-2">Add Task</button>
        </form>
        <a href="projects.php" class="btn btn-info mt-3">View Projects</a>
    </div>
</body>
</html>
