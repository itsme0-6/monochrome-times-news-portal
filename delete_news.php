<?php 
include 'db.php';

// Boot out anyone who isn't logged in at all
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// If they are an admin, delete any post. If normal user, only delete their own.
if ($is_admin) {
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $post_id);
} else {
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);
}

$stmt->execute();

// Send them back to the homepage after deleting
header("Location: index.php");
exit();
?>