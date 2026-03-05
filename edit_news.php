<?php 
include 'db.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$post_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Get existing post data (and make sure this user actually owns it)
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ? AND author_id = ?");
$stmt->bind_param("ii", $post_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) { die("You do not have permission to edit this post."); }
$post = $result->fetch_assoc();

// Handle the update submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    
    $update_stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $title, $content, $post_id);
    $update_stmt->execute();
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Edit News</title></head>
<body>
    <header><h1>THE MONOCHROME TIMES</h1><a href="index.php" class="btn btn-white">Cancel Editing</a></header>
    <div class="container">
        <h2>Edit Article</h2>
        <form method="POST">
            <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
            <textarea name="content" rows="12" required><?php echo htmlspecialchars($post['content']); ?></textarea>
            <button type="submit" class="btn">Update Article</button>
        </form>
    </div>
</body>
</html>