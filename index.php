<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>THE MONOCHROME TIMES</title>
</head>
<body>
    <header>
        <div class="nav-left">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="post_news.php" class="btn">Create New Post</a>
            <?php endif; ?>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php" class="btn btn-white">Admin Dashboard</a>
            <?php endif; ?>
        </div>
        
        <h1 style="margin:0;">THE MONOCHROME TIMES</h1>
        
        <div class="nav-right">
            <a href="index.php" class="btn btn-white">Home</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php 
                // Fixes the error by checking if the email session exists yet
                $display_name = isset($_SESSION['email']) ? explode('@', htmlspecialchars($_SESSION['email']))[0] : 'Journalist'; 
                ?>
                <a href="logout.php" class="btn btn-white">Logout (<?php echo $display_name; ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn">Login</a>
                <a href="signup.php" class="btn btn-white">Sign Up</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <img src="banner.png" alt="Global News" class="banner-img">

        <h2 class="headlines-header">Latest Headlines</h2>
        
        <?php
        $sql = "SELECT posts.*, users.email FROM posts JOIN users ON posts.author_id = users.id ORDER BY created_at DESC";
        $result = $conn->query($sql);

        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                // If an old post was made before the email switch, handle it gracefully
                $author_email = isset($row['email']) ? $row['email'] : 'Unknown';
                $author_name = explode('@', $author_email)[0]; 
                
                echo "<div class='news-card'>";
                echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
                echo "<div class='meta'>Published by " . htmlspecialchars($author_name) . " on " . date('F j, Y', strtotime($row['created_at'])) . "</div>";
                echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                
                // Security check: Only show Edit if user is the author OR an admin
               // Security check: Only show Edit if user is the author OR an admin
            // Security check: Only show Edit & Delete if user is the author OR an admin
            if(isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $row['author_id'] || (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'))) {
    echo "<div style='margin-top: 15px;'>";
    echo "<a href='edit_news.php?id=".$row['id']."' class='btn btn-white'>Edit Article</a> ";
    
    // The new delete button with a warning popup
    echo "<a href='delete_news.php?id=".$row['id']."' class='btn' onclick='return confirm(\"Are you sure you want to delete this article forever?\");'>Delete Article</a>";
    echo "</div>";
}
                echo "</div>";
            }
        } else {
            echo "<p>No news published yet. Be the first!</p>";
        }
        ?>
    </div>
</body>
</html>