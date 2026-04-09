<?php
include 'login.php';

if($_POST) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    
    $conn->query("INSERT INTO users (name, username, password, role) 
    VALUES ('$name', '$username', '$password', '$role')");
}
?>

<link rel="stylesheet" href="assets/style.css">
<div class="container">
    <h2>Sign Up</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="teacher">Teacher</option>
            <option value="student">Student</option>
        </select>
        <button type="submit">Sign Up</button>
    </form>
    <a href="login.php">Already have an account? Login</a>