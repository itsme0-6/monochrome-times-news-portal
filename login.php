<?php 
include 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if(password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role']; // Save role for admin checks
            header("Location: index.php");
            exit();
        } else { $error = "Incorrect password."; }
    } else { $error = "User not found."; }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>
    <header><h1 style="margin:auto;">THE MONOCHROME TIMES</h1></header>
    <div class="container">
        <h2>Login</h2>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <label>Gmail ID</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="logpwd" required>
                <button type="button" class="toggle-pwd" onclick="toggleLogPwd()">Show</button>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
    <script>
        function toggleLogPwd() {
            var x = document.getElementById("logpwd");
            var btn = document.querySelector(".toggle-pwd");
            if (x.type === "password") { x.type = "text"; btn.innerText = "Hide"; } 
            else { x.type = "password"; btn.innerText = "Show"; }
        }
    </script>
</body>
</html>