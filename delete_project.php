<?php
include 'db_connection.php'; // Ensure this path is correct

if (isset($_GET['id'])) {
    $projectId = $_GET['id'];

    // Prepare a statement to delete tasks associated with the project
    $deleteTasksStmt = $conn->prepare("DELETE FROM Tasks WHERE ProjectID = ?");
    $deleteTasksStmt->bind_param("i", $projectId);
    $deleteTasksStmt->execute();

    // Prepare a statement to delete the project
    $deleteProjectStmt = $conn->prepare("DELETE FROM Projects WHERE ProjectID = ?");
    $deleteProjectStmt->bind_param("i", $projectId);
    
    if ($deleteProjectStmt->execute()) {
        echo "Project deleted successfully!";
    } else {
        echo "Error deleting project: " . $conn->error;
    }

    // Close statements
    $deleteTasksStmt->close();
    $deleteProjectStmt->close();
}

// Close database connection
$conn->close();

// Redirect or provide feedback to the user
header("Location: projects.php");
exit();
?>
