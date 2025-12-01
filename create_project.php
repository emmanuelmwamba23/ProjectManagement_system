<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_name = trim($_POST['project_name']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];

    // Input validation
    if (empty($project_name) || empty($description)) {
        echo "Project name and description are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Projects (ProjectName, Description, CreatedBy) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $project_name, $description, $user_id);
        if ($stmt->execute()) {
            echo "Project created successfully!";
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
    <title>Create Project</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Create New Project</h1>
        <form method="post">
            <input type="text" name="project_name" placeholder="Project Name" class="form-control" required>
            <textarea name="description" placeholder="Project Description" class="form-control" required></textarea>
            <button type="submit" class="btn btn-success mt-2">Create Project</button>
        </form>
        <a href="projects.php" class="btn btn-info mt-3">View My Projects</a>
    </div>
</body>
</html>
