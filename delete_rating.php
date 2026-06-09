<?php
session_start();
require_once '../db.php';

// Check ID exists
if (!isset($_POST['rating_id'])) {
    $_SESSION['message'] = "Invalid rating ID.";
    header("Location: ratings.php");
    exit();
}

$rating_id = intval($_POST['rating_id']);

// DELETE rating from database
$sql = "DELETE FROM ratings WHERE rating_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $rating_id);

if ($stmt->execute()) {
    $_SESSION['message'] = "Rating deleted successfully.";
} else {
    $_SESSION['message'] = "Failed to delete rating.";
}

$stmt->close();
$conn->close();

header("Location: ratings.php");
exit();
?>
