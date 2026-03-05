<?php 
include 'db.php';
// Boot out anyone who isn't logged in
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $title, $content, $author_id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Post News</title></head>
<body>
    <header><h1>THE MONOCHROME TIMES</h1><a href="index.php" class="btn btn-white">Cancel</a></header>
    <div class="container">
        <h2>Draft a New Article</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Headline" required>
            <textarea name="content" rows="12" placeholder="Write your story here..." required></textarea>
            <button type="submit" class="btn">Publish Article</button>
        </form>
    </div>
</body>
</html>