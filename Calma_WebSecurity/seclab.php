<?php
$conn = mysqli_connect("localhost", "root", "", "security_lab");

$login_msg = "Please log in:";
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // VULNERABLE: Direct concatenation
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $login_msg = "LOGIN SUCCESSFUL! Welcome, admin.";
        } else {
            $login_msg = "Login failed: Invalid credentials.";
        }
    } else {
        // This will show us our syntax errors!
        $login_msg = "SQL ERROR: " . mysqli_error($conn);
    }
}

if (isset($_POST['update_bio'])) {
    $bio = $_POST['bio'];
    mysqli_query($conn, "UPDATE users SET bio = '$bio' WHERE username = 'admin'");
}

$res = mysqli_query($conn, "SELECT bio FROM users WHERE username = 'admin'");
$row = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Security Lab</title>
</head>

<body>

    <h1>Part 1: SQL Injection</h1>
    <form method="POST">
        User: <input type="text" name="username">
        Pass: <input type="text" name="password">
        <button name="login">Login</button>
    </form>
    <p><b>Status:</b> <?php echo $login_msg; ?></p>

    <hr>

    <h1>Part 2: Stored XSS</h1>
    <p><b>Admin Bio:</b> <?php echo htmlspecialchars($row['bio']); ?></p>
    <form method="POST">
        Update Bio: <input type="text" name="bio" style="width:300px;">
        <button name="update_bio">Update</button>
    </form>

</body>

</html>