<?php 
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row =$result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['role'] = $row['role'];
            $_SESSION['id'] = $row['id'];

            if($row['role'] == 'admin') {
                header("Location: admin.php");            
            } elseif ($row['role'] == 'teacher') {
                header("Location: teacher.php");
            } else {
                header("Location: student.php");
            }
        }
    }
}
?>
<link rel="stylesheet" href="assets/style.css">
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <a href="signup.php">Don't have an account? Sign up</a>
</div>
