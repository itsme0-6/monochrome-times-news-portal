<?php 
include 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);
    
    if($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "This Gmail ID is already registered.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Sign Up</title></head>
<body>
    <header><h1 style="margin:auto;">THE MONOCHROME TIMES</h1></header>
    <div class="container">
        <h2>Register</h2>
        <?php if($error) echo "<div class='error'>$error</div>"; ?>
        <form method="POST">
            <label>Gmail ID</label>
            <input type="email" name="email" pattern=".*@gmail\.com$" title="Please use a @gmail.com address" required>
            
            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="pwd" required>
                <button type="button" class="toggle-pwd" onclick="togglePwd()">Show</button>
            </div>
            <button type="button" class="suggest-btn" onclick="suggestPassword()">Recommend Strong Password</button>
            <br>
            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <script>
        function togglePwd() {
            var x = document.getElementById("pwd");
            var btn = document.querySelector(".toggle-pwd");
            if (x.type === "password") { x.type = "text"; btn.innerText = "Hide"; } 
            else { x.type = "password"; btn.innerText = "Show"; }
        }

        function suggestPassword() {
            var chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
            var pwd = "";
            for (var i = 0; i < 16; i++) {
                pwd += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById("pwd").value = pwd;
            document.getElementById("pwd").type = "text"; // Show it to the user
            document.querySelector(".toggle-pwd").innerText = "Hide";
            alert("Suggested strong password generated! Make sure to save it.");
        }
    </script>
</body>
</html>