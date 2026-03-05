<?php 
include 'db.php';
// Boot out anyone who isn't logged in OR isn't an admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { 
    die("Access Denied: You must be an administrator to view this page."); 
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Admin Dashboard</title></head>
<body>
    <header>
        <div class="nav-left"><a href="index.php" class="btn btn-white">Back to Home</a></div>
        <h1 style="margin:0;">ADMIN DASHBOARD</h1>
        <div class="nav-right"></div>
    </header>

    <div class="container">
        <h2>Registered Users</h2>
        <table style="width:100%; text-align:left; border-collapse: collapse; margin-bottom: 40px;">
            <tr style="border-bottom: 2px solid #000;">
                <th>ID</th><th>Email</th><th>Role</th>
            </tr>
            <?php
            $users = $conn->query("SELECT id, email, role FROM users");
            while($u = $users->fetch_assoc()) {
                echo "<tr style='border-bottom: 1px solid #ccc;'>";
                echo "<td>".$u['id']."</td><td>".htmlspecialchars($u['email'])."</td><td><b>".$u['role']."</b></td>";
                echo "</tr>";
            }
            ?>
        </table>

        <h2>Total News Posts: <?php echo $conn->query("SELECT COUNT(*) as c FROM posts")->fetch_assoc()['c']; ?></h2>
    </div>
</body>
</html>